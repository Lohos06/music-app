# Music App

## Pour Demarrer le projet en local (j'espere j'ai rien oublié)

Copy-Item .env.example .env
php artisan key:generate

composer install
npm install

Lancer un serveur SQL (Laragon, Wamp)
php artisan serve
npm run dev

php artisan storage:link
php artisan migrate --seed

## Pour utiliser le projet

Pages Musiques disponibles
PAges playlists et api necessitent une connexion
Ajout, modification et suppression de musiques disponibles si admin

Compte de connexion de test user :
- test@gmail.com
- test

Compte de connection admin :
- admin@gmail.com
- admin

## test de l'api
http://127.0.0.1:8000/api/playlists

parametres :
    x-api-key => votre clée