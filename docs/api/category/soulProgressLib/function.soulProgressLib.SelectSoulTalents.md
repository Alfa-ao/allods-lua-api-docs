---
description: Выбирает таланты души.
---

# soulProgressLib.SelectSoulTalents

Выбирает таланты души.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
soulProgressLib.SelectSoulTalents( talents: table )
```

Функция выполняет выбор талантов души на основе переданного списка идентификаторов узлов дерева.

## Список параметров

- **`talents`** `(table of number(int16_t)` - список (индексирован с `1`) идентификаторов выбранных талантов (узлов дерева талантов души).

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Выбор талантов души

```lua
local talents = { 1, 2, 3 }
soulProgressLib.SelectSoulTalents( talents )
```

## Смотрите также

- [soulProgressLib.RerollSoulTalents](/api/category/soulProgressLib/function.soulProgressLib.RerollSoulTalents.md)
- [EVENT_SOUL_PROGRESS_TALENTS_CHANGED](/api/events/events.EVENT_SOUL_.md#event-soul-progress-talents-changed)