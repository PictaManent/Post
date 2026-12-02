# PostSrl

Tema WordPress custom per [postsrl.com](https://postsrl.com).

## Struttura

- `wp-content/themes/postsrl/`: il tema (l'unica cosa da caricare sul server).
- `docker-compose.yml`, `docker/`: ambiente locale.
- `.data/`: database e uploads locali (fuori da git).
- `CHANGELOG.md`: registro delle versioni del tema (`0.x` in sviluppo, `1.0.0` = messa online definitiva).

La home è la pagina "Home" con il template "Home" (`page-templates/home.php`), impostata come
pagina iniziale; ogni sezione è un file in `template-parts/home/`.

## Ambiente locale

Serve Docker Desktop.

```bash
docker compose up -d      # avvia
docker compose down       # ferma
```

- Sito: http://localhost:9040 (admin: http://localhost:9040/wp-admin)
- phpMyAdmin: http://localhost:9041
- Mailpit (email inviate da WordPress in locale, per esempio dal form contatti): http://localhost:9042

WordPress (core e plugin) sta nel volume Docker `post_wp_core`, che l'immagine riempie al primo
avvio; dalla repo arrivano solo il tema e `docker/wp-config.php`.

Comandi WP-CLI:

```bash
docker compose run --rm wpcli wp <comando>
# es. docker compose run --rm wpcli wp plugin list
```

## Hosting

Register.it (piattaforma teamblue). FTP semplice, senza TLS, host `postsr.ftp.tb-hosting.com`:
il tema va in `www/wp-content/themes/postsrl/`. Le credenziali non vanno nella repo.
