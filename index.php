<?php
session_start();

require_once "Creud/database.php";
require_once "Creud/insert.php"; // غير باش نستخدم Select و Info
require_once "friendUser/affichage.php";

if (!isset($_SESSION['id'])) {
    header("Location: signupLogin/login.php");
    exit;
}

if (isset($_GET['login']) && $_GET['login'] === 'false') {
    session_destroy();
    header("Location: signupLogin/login.php");
    exit;
}

// ✅ هادو خاصين للـ affichage فقط
$select = new Select();
$user   = new Info($_SESSION['id']);


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <title>Chat UI</title>
    <script src="https://cdn.tailwindcss.com"></script>

<body class="h-screen bg-gray-100" data-userid="<?= $_SESSION['id'] ?>">

    <div class="flex h-full">

        <aside class="w-[30%] bg-white border-r border-gray-200 flex flex-col">

            <div class="p-4 border-b font-semibold text-lg flex w-full justify-start gap-2 items-center">
                <a href="index.php?login=false"><img class="w-5 h-5" src="image/logout.svg" alt=""></a>
             <b> <?php echo $user->result['name'] ?> </b> 
            </div>

            <div class="p-3">
                <input type="text" placeholder="Rechercher..."
                    class="w-full px-3 py-2 rounded-lg bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <div class="flex-1 overflow-y-auto gap-2">
                

                <div class="flex items-center gap-3 p-3 bg-blue-50 cursor-pointer">
                    <div class="w-10 h-10 rounded-full bg-gray-300"></div>
                    <div class="flex-1">
                        <p class="font-medium">Void</p>
                        <p class="text-sm text-gray-500 truncate">Tu es là ?</p>
                    </div>
                </div>

                <?php  foreach ($affichage->result as $key => $value) : if($value['id'] !== $_SESSION['id']):?>

                <div class="flex items-center gap-3 p-3 hover:bg-gray-100 cursor-pointer border-t-[1px] border-b-[1px] border-gray-400">
                    <div class="w-10 h-10 rounded-full bg-gray-300"></div>
                    <div class="flex-1">
                        <p class="font-medium"><?php echo $value['name'] ?></p>
                        <p class="text-sm text-gray-500 truncate">Dernier message...</p>
                    </div>
                </div>

                <?php endif; endforeach;?>

            </div>
        </aside>

        <main class="flex-1 flex flex-col bg-gray-50">

            <div class="p-4 bg-white border-b flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gray-300"></div>
                <div>
                    <p class="font-semibold">Void</p>
                    <p class="text-sm text-gray-500">En ligne</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-4">

                

                <?php foreach ($select->SelectMessage() as $key => $value): if($value['sender_id'] !== $_SESSION['id']):?>
                    <div class="flex items-start gap-3 w-full">

                        <div class="w-10 h-10 rounded-full bg-gray-300 flex-shrink-0"></div>

                        <div class="bg-white p-3 rounded-lg shadow">

                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-sm text-gray-800"><?php

                                  echo $value['user_name'] 
                                  
                                  ?> </span>
                                <span class="text-xs text-gray-400"><?php  echo $value['send_at'] ?></span>
                            </div>

                            <p class="text-gray-700 text-sm">
                                <?php  echo $value['message_text'] ?>
                            </p>
                        </div>
                    </div>

                <?php else:  ?>

                <div class="flex items-start justify-end gap-3 w-full">


                        <div class="bg-blue-500 p-3 rounded-lg shadow">

                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-sm text-white"><?php  echo $value['message_text']  ?></span>
                            </div>

                            <p class="text-gray-700 text-sm">
                                <?php  echo $value['send_at'] ?>
                            </p>
                        </div>
                    </div>

                <?php endif; endforeach;  ?>

            </div>

            <form id="chatForm" class="p-4 bg-white border-t flex items-center gap-3">
    <input
        id="messageInput"
        type="text"
        placeholder="Écrire un message..."
        class="flex-1 px-4 py-2 rounded-full bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
    />
    <button
        type="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600"
    >
        Envoyer
    </button>
</form>

        </main>
    </div>

    

</body>
<script src="index.js"></script>
</html>