# Internal chat and notifications

## Conversations

Support direct and group conversations for authorized staff. Store messages in MySQL with sender, conversation and timestamp. Show history with pagination, unread counts and read status. Customer or payment links must respect record permissions.

## Real-time delivery

Use Laravel Reverb and Echo for private channels. Authorize channel subscriptions using current membership. Persist messages before broadcasting after commit. On reconnect, fetch missed messages from the server.

## Permissions

Only members may read or send messages in a conversation unless an explicit approved access rule applies. Validate group membership changes. Removing a member must block subsequent API access and channel authorization. Define how active subscriptions are revoked on membership change.

## Notifications

Create in-app notifications for new messages, payment requests, approval, rejection, completion, chargebacks, earnings and payouts. Link to records only when the recipient has access. Mark individual notifications read.

## Operations

Apply message length and rate limits. Escape text when rendering. Retain chat history according to the client-approved retention policy. File attachments, presence and typing indicators require confirmation if added to scope.
