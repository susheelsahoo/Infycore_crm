# Deployment and operations

## Environments

Maintain local, staging and production environments with separate databases and secrets. Confirm hosting supports the selected PHP and Laravel versions, Composer, MySQL, queue workers and WebSockets.

For a full single-server guide using `crminfycore.in`, see [Server setup](15-server-setup.md).

## Release checklist

1. Back up the database and verify the rollback plan.
2. Deploy the approved Git revision and install locked production dependencies.
3. Build frontend assets in CI or a build environment and deploy the output.
4. Configure environment variables, HTTPS, trusted proxies and private storage. Set unique `REVERB_APP_KEY` and `REVERB_APP_SECRET` values, and restrict `REVERB_ALLOWED_ORIGINS` to the deployed CRM host.
   Configure a mail transport before creating staff accounts so password setup links can be delivered. The local log mailer writes generated links to application logs.
5. Run reviewed migrations and cache configuration as appropriate.
6. Start queue workers, the scheduler and Reverb under a process supervisor. The scheduler should run `php artisan schedule:run` every minute; Reverb can be started with `php artisan reverb:start`.
7. Run smoke tests for login, customer access, payment completion, earnings and chat.
8. Monitor application errors, queue failures and WebSocket connections.

## Backups and recovery

Agree backup frequency and retention with the client. Back up the database and private receipts securely. Test restoration in staging. For schema changes, prepare a forward fix or tested rollback and avoid destructive changes to financial records.

## Handover

Provide source code, migrations, environment variable reference without secrets, deployment instructions, role guides and a knowledge-transfer session. Document operational owners and support terms once agreed.

## Production checks

Disable debug mode, restrict service ports, verify HTTPS and ensure only authorized staff can access receipts. Check scheduled jobs and test an alert route before launch.
