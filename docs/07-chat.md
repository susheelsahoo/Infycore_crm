# Internal chat and notifications

## Conversations

Support direct and group conversations for authorized staff. Store messages in MySQL with sender, conversation and timestamp. Show history with pagination, unread counts and read status. Customer or payment links must respect record permissions.

Any active user may start a direct conversation with any other active user. The creator of a group manages its membership. Group conversations have at least three participants and support up to 50 active members; the creator remains a member. Messages are retained for one year; delete messages older than one year daily. Message text is limited to 5,000 characters.

## Real-time delivery

Use Laravel Reverb and Echo for private channels. Authorize each user's private channel to that active user. Persist messages before broadcasting after commit and send each event only to current conversation members. On reconnect, fetch missed messages from the server.

## Permissions

Only members may read or send messages in a conversation. Validate group membership changes. Removing a member immediately blocks subsequent history and send requests. Live message events use per-user private channels and the current member list; a removed user receives an access-revoked notice and receives no future conversation events, even while their user channel remains connected.

## Notifications

Create in-app notifications for new messages, payment requests, approval, rejection, completion, chargebacks, earnings and payouts. Link to records only when the recipient has access. Mark individual notifications read.

## Operations

Apply message length and rate limits. Escape text when rendering. The approved retention period is one year. File attachments, presence and typing indicators are outside the current scope.
