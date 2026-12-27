# Zarvan Store — Hostinger CI/CD Deployment Guide

This guide documents the automated GitHub Actions CI/CD pipeline for **Zarvan Store** (`Laravel 13.48.0`, `PHP 8.3`, no Vite/Node.js build step).

---

## 1. Architecture Overview

- **Production Branch:** `master`
- **Workflow File:** `.github/workflows/ci-cd.yml`
- **Deployment Method:** GitHub Actions CI → Production Artifact (`vendor/` built on PHP 8.3) → SSH `rsync` to Hostinger.
- **Zero-Data-Loss Guarantees:**
  - Never runs `migrate:fresh` or `db:wipe`.
  - Never overwrites `.env`, `storage/`, `public/storage`, or `public/images/store/`.
  - Automatically runs a compressed `mysqldump` backup to `~/backups/` (retaining the latest 7 backups) before running `php artisan migrate --force`.
  - Uses a `trap` around `php artisan down` / `php artisan up` so the site is never left stuck in maintenance mode if a step fails.

---

## 2. Required GitHub Secrets

In your GitHub repository, go to **Settings → Secrets and variables → Actions → New repository secret** and add:

| Secret Name | Example Value | Description |
| :--- | :--- | :--- |
| `HOSTINGER_SSH_HOST` | `185.xxx.xxx.xxx` or `srv123.hstgr.io` | Hostinger SSH hostname/IP (from **hPanel → Advanced → SSH Access**) |
| `HOSTINGER_SSH_PORT` | `65002` | Hostinger SSH port (Hostinger commonly uses `65002`) |
| `HOSTINGER_SSH_USER` | `u123456789` | Hostinger SSH username |
| `HOSTINGER_SSH_KEY` | `-----BEGIN OPENSSH PRIVATE KEY----- ...` | Private SSH key authorized on Hostinger |
| `HOSTINGER_DEPLOY_PATH` | `/home/u123456789/domains/yourdomain.com/public_html` | Absolute path to Laravel root on Hostinger |
| `APP_URL` | `https://yourdomain.com` | Live HTTPS URL used for post-deploy `/up` & `/` verification |

---

## 3. Hostinger SSH Configuration

1. Generate a dedicated deploy key pair on your local machine:
   ```bash
   ssh-keygen -t ed25519 -C "github-actions-zarvan" -f ~/.ssh/zarvan_deploy
   ```
2. Copy the **public** key (`~/.ssh/zarvan_deploy.pub`) into Hostinger:
   - Open **Hostinger hPanel → Advanced → SSH Access** (enable SSH if disabled).
   - Append the public key to `~/.ssh/authorized_keys` on your Hostinger account:
     ```bash
     mkdir -p ~/.ssh && chmod 700 ~/.ssh
     echo "YOUR_PUBLIC_KEY_LINE" >> ~/.ssh/authorized_keys
     chmod 600 ~/.ssh/authorized_keys
     ```
3. Paste the **private** key (`~/.ssh/zarvan_deploy`) into the `HOSTINGER_SSH_KEY` GitHub Secret.
4. Ensure your production `.env` already exists at `$HOSTINGER_DEPLOY_PATH/.env` with:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_NAME=ZARVAN`
   - `APP_URL=https://yourdomain.com`
   - Your production `DB_*` credentials.

---

## 4. Deployment Workflow

1. Developer pushes to `master` (or opens a Pull Request to `master`).
2. **`ci` job runs:**
   - Checks out code and sets up PHP `8.3`.
   - Validates `composer.json` (`composer validate --strict`).
   - Lints all PHP files in `app/`, `config/`, `database/`, `routes/`.
   - Verifies zero `@vite` directives exist in Blade views.
   - Runs `php artisan migrate --force` and `php artisan test` against an isolated SQLite test database.
   - Installs `--no-dev --optimize-autoloader` dependencies and uploads the `zarvan-release` artifact.
3. **`deploy` job runs (only on `master` when `ci` succeeds):**
   - Takes a `mysqldump` backup on Hostinger (`~/backups/zarvan_YYYYMMDD_HHMMSS.sql.gz`).
   - Syncs the release via `rsync` while preserving `.env`, `storage/`, `public/storage`, and `public/images/store/`.
   - Runs `php artisan down`, `php artisan migrate --force`, `config:cache`, `route:cache`, `view:cache`, `storage:link`, permission checks (`775` on `storage` & `bootstrap/cache`), `queue:restart`, and `php artisan up`.
   - Verifies HTTP `200` on `$APP_URL/up` and `$APP_URL/`.

---

## 5. Manual Deployment

1. Go to your GitHub repository → **Actions** tab.
2. Select **Zarvan Store CI/CD** in the left sidebar.
3. Click **Run workflow** → choose branch `master` → keep `Deploy to Hostinger production` checked → click **Run workflow**.

---

## 6. Inspecting Logs & Troubleshooting

- **Viewing Logs:** Open **GitHub → Actions → Zarvan Store CI/CD**, click the latest run, and expand the `ci` or `deploy` step logs. On Hostinger, check `$HOSTINGER_DEPLOY_PATH/storage/logs/laravel.log`.
- **SSH Connection Refused / Timeout:** Verify `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_PORT` (often `65002` on Hostinger), and that SSH Access is enabled in hPanel.
- **500 Error After Deploy:** SSH into Hostinger and check `storage/logs/laravel.log` and ensure `$HOSTINGER_DEPLOY_PATH/.env` has `APP_KEY` and valid `DB_*` values.
- **Images Not Loading:** Seeded images live in `public/images/store/` (preserved by `rsync`). For admin-uploaded images in `storage/app/public/`, the `/storage/{path}` fallback route in `routes/web.php` serves them even if symlinks are restricted.

---

## 7. Safe Rollback Procedure

### Code Rollback
1. Locally, revert the problematic commit on `master` and push:
   ```bash
   git revert <bad-commit-sha>
   git push origin master
   ```
   GitHub Actions will automatically test and deploy the reverted state.
2. Or re-run a previous successful workflow in **GitHub → Actions**.

### Database Rollback (if a migration must be undone)
1. SSH into Hostinger:
   ```bash
   ssh -p 65002 u123456789@HOSTINGER_SSH_HOST
   cd /home/u123456789/domains/yourdomain.com/public_html
   ```
2. Put the site into maintenance mode, restore the pre-deploy backup, and bring the site back up:
   ```bash
   php artisan down
   gunzip -c ~/backups/zarvan_YYYYMMDD_HHMMSS.sql.gz | mysql -h "$DB_HOST" -u "$DB_USER" -p "$DB_NAME"
   php artisan up
   ```
