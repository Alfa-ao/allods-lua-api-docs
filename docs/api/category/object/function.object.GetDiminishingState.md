---
description: Возвращает информацию о диминишинге (сопротивлении контролю) объекта.
---

# object.GetDiminishingState

Возвращает информацию о диминишинге (сопротивлении контролю) объекта.

## Описание

::: danger VERSION: <Badge type="warning" text="18.0.0" />

DEPRECATED: Функция устарела и помечена к удалению. Отслеживайте диминишинг через бафы по `sysName`.

```lua
object.GetDiminishingState( objectId: ObjectId ): table
```
:::

Функция извлекает и возвращает таблицу, в которой ключом является группа диминишинга, а значением - уровень диминишинга (от 0 до 3).

::: warning Важно!
Функция вернет валидные данные только если для объекта запущено отслеживание диминишинга, смотри `object.StartCheckDiminishing`
:::

## Список параметров

- **`objectId`** `(ObjectId)` - идентификатор объекта.

## Возвращаемые значения

Возвращает `table` - таблица, в которой ключом является группа `ENUM_DiminishingGroup`, а значением - уровень диминишинга (от 0 до 3).

## Примеры

### Получение состояния диминишинга

```lua
local diminishingState = object.GetDiminishingState( avatar.GetId() )
```

## Смотрите также

- [EVENT_OBJECT_DIMINISHING_GROUP_CHANGED](/api/events/events.EVENT_OBJECT_.md#event-object-diminishing-group-changed)
- [EVENT_OBJECT_DIMINISHING_CHANGED](/api/events/events.EVENT_OBJECT_.md#event-object-diminishing-changed)
- [ENUM_DiminishingGroup](/api/enums/enums.ENUM_DiminishingGroup.md)