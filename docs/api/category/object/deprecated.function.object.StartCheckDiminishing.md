---
description: Начинает отслеживать информацию о диминишинге (сопротивлении контролю) объекта.
---

# object.StartCheckDiminishing

Начинает отслеживать информацию о диминишинге (сопротивлении контролю) объекта.

<Badge type="warning" text="18.0.0" />

## Описание

::: danger (DEPRECATED)
Функция устарела и помечена к удалению. Отслеживание диминишинга производится через бафы по `sysName`.

```lua
object.StartCheckDiminishing( objectId: ObjectId )
```
:::

Начало отслеживания информации о диминишинге (сопротивлении контролю) объекта.

## Список параметров

- **`objectId`** `(ObjectId)` - Идентификатор объекта.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Отслеживание диминишинга

```lua
object.StartCheckDiminishing( avatar.GetId() )
```

## Смотрите также

- [EVENT_OBJECT_DIMINISHING_GROUP_CHANGED](/api/events/events.EVENT_OBJECT_.md#event-object-diminishing-group-changed)
- [EVENT_OBJECT_DIMINISHING_CHANGED](/api/events/events.EVENT_OBJECT_.md#event-object-diminishing-changed)
- [ENUM_DiminishingGroup](/api/enums/enums.ENUM_DiminishingGroup.md)