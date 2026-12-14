# Chat PHP — prototype

Prototype de messagerie web avec comptes, liste de contacts et échanges en temps réel via WebSocket (Ratchet).

## Structure

- `index.php` et `index.js` : interface de chat.
- `server.php` et `src/chat.php` : serveur WebSocket et gestion des messages.
- `signupLogin/`, `friendUser/` et `Creud/` : comptes, contacts et accès aux données.

## Démarrage

Installe les dépendances avec `composer install`. Configure une base de développement pour les scripts PHP, démarre le serveur WebSocket avec `php server.php` et sers les pages via un serveur PHP local.
