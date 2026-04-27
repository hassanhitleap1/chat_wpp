Build a complete WhatsApp CRM web application using the Yii2 PHP framework (advanced template) with MySQL database. The application is a multi-user, multi-account WhatsApp inbox that integrates with the Meta Cloud API (WhatsApp Business API v19.0).

Tech stack:
- Backend: Yii2 Advanced Template (PHP 8.1+)
- Database: MySQL 8.0
- Frontend: Yii2 views + Bootstrap 5 + vanilla JS (no Vue/React)
- WhatsApp: Meta Cloud API (official, graph.facebook.com/v19.0)
- Auth: Yii2 built-in (yii\web\User) with RBAC roles
- Queue: Yii2 queue extension (db driver) for async message sending
- Real-time: polling every 3 seconds (no websocket required)