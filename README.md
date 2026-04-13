# AzerothCore Playermap — Docker

Веб-карта онлайн игроков AzerothCore сервера.

Оригинал: https://github.com/azerothcore/playermap

## Быстрый старт

### 1. Настроить `.env`

```env
DB_HOST=host.docker.internal   # или IP сервера AzerothCore
DB_USER=root
DB_PASSWORD=свой_пароль
DB_AUTH=acore_auth
DB_WORLD=acore_world
DB_CHAR=acore_characters

SERVER_LAN=127.0.0.1           # IP worldserver изнутри
SERVER_WAN=ВАШ_ВНЕШНИЙ_IP      # IP который видят игроки
SERVER_PORT=8085
```

### 2. Запуск

```bash
docker compose up -d --build
```

### 3. Открыть в браузере

http://localhost:8080

## Требования

- MySQL AzerothCore должен быть доступен с контейнера
- У `realm_id = 1` должна быть запись в `acore_auth.realmlist`
  (если realm_id другой — поправить в `pomm_conf.php` оригинала)

## Порты

| Порт | Назначение |
|------|------------|
| 8080 | Веб-интерфейс карты |
