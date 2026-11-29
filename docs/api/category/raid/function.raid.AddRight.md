---
description: Добавляет право члену рейда.
---

# raid.AddRight

Добавляет право члену рейда.

[<Badge type="warning" text="^18.0.0" />](/changelog/18.0.0.md#18.0.0-UniqueId) <Badge type="tip" text="Pre-Release" />

## Описание

```lua
raid.AddRight( uniqueId: UniqueId, right: number )
```

Функция выполняет добавление указанного права члену рейда.

## Список параметров

- **`uniqueId`** `(UniqueId)` - Идентификатор участника отряда.

- **`right`** `(number(RAID_MEMBER_RIGHT_*))` - Добавляемое право.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Добавление права участнику

```lua
raid.AddRight( playerId, right )
```

## Смотрите также

- [RAID_MEMBER_RIGHT_*](/api/constants/constants.RAID_MEMBER_RIGHT.md)