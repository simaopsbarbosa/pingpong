# lbaw2522

> development instructions and help

## setting up

after [installing every dependency](README_lbaw.md#installing-local-php-dependencies), you should install all local dependencies required for development:

```bash
composer install
npm install
```

then, you can seed the database using:

```bash
# required at first run and after database script changes
php artisan db:seed
```

## running the project

for simpler dev experience, you should use the `./dev.sh` script. make it executable with `chmod +x dev.sh`, and then you can just run `./dev.sh`

if you can't or don't want to, you can just open two terminals and run: 

```bash
npm run dev     # starts Vite in watch mode
php artisan serve   # starts Laravel
```
## testing

you can run the tests using `php artisan test`

## common issues 

if you are facing issues, these commands often help:

```bash
php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan cache:clear
```

### delivery css is broken

if the delivery css is broken, it's because you forgot to run `npm run build` before making the delivery.
