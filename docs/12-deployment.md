# Deployment and operations

## Environments

Maintain local, staging and production environments with separate databases and secrets. Confirm hosting supports the selected PHP and Laravel versions, Composer, MySQL, queue workers and WebSockets.

## Release checklist

1. Back up the database and verify the rollback plan.
2. Deploy the approved Git revision and install locked production dependencies.
3. Build frontend assets in CI or a build environment and deploy the output.
4. Configure environment variables, HTTPS, trusted proxies and private storage.
5. Run reviewed migrations and cache configuration as appropriate.
6. Start queue workers, the scheduler and Reverb under a process supervisor.
7. Run smoke tests for login, customer access, payment completion, earnings and chat.
8. Monitor application errors, queue failures and WebSocket connections.

## Backups and recovery

Agree backup frequency and retention with the client. Back up the database and private receipts securely. Test restoration in staging. For schema changes, prepare a forward fix or tested rollback and avoid destructive changes to financial records.

## Handover

Provide source code, migrations, environment variable reference without secrets, deployment instructions, role guides and a knowledge-transfer session. Document operational owners and support terms once agreed.

## Production checks

Disable debug mode, restrict service ports, verify HTTPS and ensure only authorized staff can access receipts. Check scheduled jobs and test an alert route before launch.
