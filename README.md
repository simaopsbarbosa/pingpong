<div align="center">
    
<img width="full" alt="PingPong" src="https://github.com/user-attachments/assets/ceb2b860-4c51-4034-abef-65069589beec" />

### PingPong Q&A

[**Wiki**](https://github.com/simaopsbarbosa/PingPong/wiki) &nbsp;&bull;&nbsp; [**LBAW**](https://sigarra.up.pt/feup/pt/ucurr_geral.ficha_uc_view?pv_ocorrencia_id=560108)

</br>

</div>



PingPong Q&A helps communities share and build knowledge in a simple, organized way. By making it easy to ask questions, find answers, and recognize contributions, it encourages people to engage and learn together. With smart search, badges, and an interface that works on any device, the platform makes knowledge easier to discover, trust, and keep for the long term.

</br>


## Setting up

After [installing every dependency](README_lbaw.md#installing-local-php-dependencies), you should install all local dependencies required for development:

```bash
composer install
npm install
```

Then, you can seed the database using:

```bash
# required at first run and after database script changes
php artisan db:seed
```

## Running the project

For simpler dev experience, you should use the `./dev.sh` script. make it executable with `chmod +x dev.sh`, and then you can just run `./dev.sh`

If you can't or don't want to, you can just open two terminals and run: 

```bash
npm run dev     # starts Vite in watch mode
php artisan serve   # starts Laravel
```
## Testing

You can run the tests using `php artisan test`

## Common issues 

If you are facing issues, these commands often help:

```bash
php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan cache:clear
```
