# Internal chat and notifications

## Conversations

Support direct and group conversations for authorized staff. Store messages in MySQL with sender, conversation and timestamp. Show history with pagination, unread counts and read status. Customer or payment links must respect record permissions.

Any active user may start a direct conversation with any other active user. The creator of a group manages its membership. Group conversations have at least three participants and support up to 50 active members; the creator remains a member. Messages are retained for one year; delete messages older than one year daily. Message text is limited to 5,000 characters.

Messages may include up to five attachments, each no larger than 10 MB. Accept images (JPG, PNG, GIF, WebP), PDF, Word, Excel, CSV and plain text files. Store attachments on the private local disk and serve them only to active conversation members. Remove attachment files when their messages expire or their conversation is deleted.

## Real-time delivery

Use Laravel Reverb and Echo for private channels. Authorize each user's private channel to that active user. Persist messages before broadcasting after commit and send each event only to current conversation members. On reconnect, fetch missed messages from the server.

## Permissions

Only members may read or send messages in a conversation. Validate group membership changes. Removing a member immediately blocks subsequent history and send requests. Live message events use per-user private channels and the current member list; a removed user receives an access-revoked notice and receives no future conversation events, even while their user channel remains connected.

Conversation deletion removes the conversation and its messages for every participant. Any direct-conversation member may delete a direct conversation; confirm deletion in the interface before submitting it. Group members leave through the group menu. If the creator leaves, ownership transfers to the earliest remaining member; leaving removes the group if no members remain.

## Notifications

Notification inbox and event delivery are not implemented. The chat unread count is implemented separately. When notifications are added, link to records only when the recipient has access and support marking individual notifications read.

## Operations

Apply message length, attachment type, attachment size and rate limits. Escape text and attachment names when rendering. The approved retention period is one year. Presence and typing indicators are outside the current scope.
