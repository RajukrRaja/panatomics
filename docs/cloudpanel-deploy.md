# Patrozen CloudPanel deployment

The main branch uses CI followed by a protected, opt-in production job. CI success alone is not a deployment.

Repository variables:
- DEPLOY_PATH=/home/patrozen/htdocs/patrozen.com
- HEALTH_URL=https://patrozen.com/services/technical-seo
- DEPLOY_ENABLED=true only after the server and SSH setup are verified.

Required GitHub Actions secrets (repository or production environment):
- SSH_HOST: verified public address/hostname for the live server
- SSH_USER: patrozen (dedicated CloudPanel site user, not root)
- SSH_PRIVATE_KEY: dedicated deployment SSH identity
- SSH_KNOWN_HOSTS: independently verified public host-key entry for that host

Confirm the CloudPanel virtual host serves this existing checkout's public directory and verify the site's user, authorized SSH key, host-key fingerprint, PHP/composer/rsync availability, and clean main branch before enabling deployment. Do not disable SSH host-key validation or use root as the deployment user.

The deployment locks the site, confirms the tested main revision and a fast-forward relationship, refuses local changes and migration changes, takes a source/build backup outside the web root, preserves .env and storage, installs composer dependencies, publishes CI-built assets, and checks the live Technical SEO content plus sitemap. It attempts rollback if deployment or health checking fails. Database migrations are intentionally blocked until reviewed and backed up separately.

After the SSH configuration is complete, set DEPLOY_ENABLED=true and use Actions → PATROZEN CI/CD → Run workflow (main). Check both ci and deploy jobs plus the live URLs. A skipped deploy job is not successful production deployment.
