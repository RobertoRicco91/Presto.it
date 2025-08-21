COMANDI da fare dopo il pull

- composer i

altri:

- php artisan migrate
- php artisan migrate:fresh
- php artisan db:seed
- php artisan db:seed --class=CategorySeeder
- php artisan livewire:publish --config

COMANDI per pulire

- php artisan route:clear
- php artisan config:clear
- php artisan cache:clear

Il comando php artisan scout:flush rimuove tutti i record di un modello da un indice di ricerca;
il comando php artisan scout:import invece importa tutti i record di un modello in un indice di ricerca.

- php artisan scout:flush "App\Models\Article"
- php artisan scout:import "App\Models\Article"
- php artisan scout:status

COMANDI per diventare REVISORE

- php artisan app:make-user-revisor emailUtente


COMANDO QUEUE 
- php artisan queue:work

