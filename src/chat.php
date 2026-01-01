<?php

namespace MyApp;

use ratchet\MessageComponentInterface;

use Ratchet\ConnectionInterface;
use Ratchet\WebSocket\WsConnection;

use PDO;

require_once __DIR__ . '/../Creud/database.php';

class Chat implements MessageComponentInterface {

    protected $clients;
    protected $db;

    public function __construct() {
        $this->clients = new \SplObjectStorage();
        $this->db = \Database::connection();
        echo "Chat server started...\n";
    }

    public function onOpen(ConnectionInterface $conn) {

    /** @var WsConnection $conn */
    $request = $conn->httpRequest;

    parse_str($request->getUri()->getQuery(), $query);

    // نخلق userId يدويًا
    $conn->userId = $query['user_id'] ?? null;

    $this->clients->attach($conn);

    echo "User {$conn->userId} connected\n";
}


    public function onMessage(ConnectionInterface $from, $msg)
{
    if (!isset($from->userId)) return;

    $data = json_decode($msg, true);
    if (!$data || empty($data['message'])) return;

    $message = $data['message'];

    // insert DB
    $sql = "INSERT INTO message (id_user, message, send_at)
            VALUES (:id, :msg, NOW())";

    $stm = $this->db->prepare($sql);
    $stm->execute([
        ':id' => $from->userId,
        ':msg' => $message
    ]);

    // prepare payload
    $payload = json_encode([
        'user_id' => $from->userId,
        'message' => $message,
        'time' => date('H:i')
    ]);

    // 🔥 broadcast
    foreach ($this->clients as $client) {
        $client->send($payload);
    }
}




    public function onClose(ConnectionInterface $conn) {

    $this->clients->detach($conn);

    $userId = $conn->userId ?? 'unknown';

    echo "User {$userId} disconnected\n";
}


    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Error: {$e->getMessage()}\n";
        $conn->close();
    }
}
