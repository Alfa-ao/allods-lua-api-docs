---
description: Назначает нового лидера рейда.
---

# raid.ChangeLeader

Назначает нового лидера рейда.

[<Badge type="warning" text="^18.0.0" />](/changelog/18.0.0.md#18.0.0-UniqueId) <Badge type="tip" text="Pre-Release" />

## Описание

```lua
raid.ChangeLeader( uniqueId: UniqueId )
```

Функция отправляет запрос на назначение указанного участника отряда новым лидером рейда.

## Список параметров

- **`uniqueId`** `(UniqueId)` - Идентификатор участника отряда, назначаемого новым лидером.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Назначение нового лидера рейда

```lua
raid.ChangeLeader( playerId )
```