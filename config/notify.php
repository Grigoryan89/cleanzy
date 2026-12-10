<?php
// Optional instant notifications to your phone through a Telegram bot (free). Put both values in .env:
// TELEGRAM_BOT_TOKEN=123456:ABC...   TELEGRAM_CHAT_ID=123456789
// CRON_KEY is a secret word used by the daily cron job that e-mails reminders to customers.
return ['telegram_token' => env('TELEGRAM_BOT_TOKEN'), 'telegram_chat' => env('TELEGRAM_CHAT_ID'), 'cron_key' => env('CRON_KEY')];
