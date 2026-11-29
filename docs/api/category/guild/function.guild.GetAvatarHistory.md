---
description: Инициирует запрос истории участников гильдии.
---

# guild.GetAvatarHistory

Инициирует запрос истории участников гильдии.

## Описание

::: danger Удалено

<Badge type="danger" text="18.0.0" />

```lua
guild.GetAvatarHistory()
```
:::

Функция отправляет запрос на получение истории участников гильдии. Результат выполнения передается через событие `EVENT_GUILD_AVATAR_HISTORY`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Запрос истории гильдии

```lua
guild.GetAvatarHistory()
```

## Смотрите также

- [EVENT_GUILD_AVATAR_HISTORY](/api/events/events.EVENT_GUILD_.md#event-guild-avatar-history)