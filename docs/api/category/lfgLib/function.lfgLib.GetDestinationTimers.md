---
description: Возвращает информацию о таймерах активности LFG.
---

# lfgLib.GetDestinationTimers

Возвращает информацию о таймерах активности LFG.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
lfgLib.GetDestinationTimers( destinationId: LfgDestinationId ): table
```

Функция возвращает таблицу с информацией о таймерах активности LFG для указанной целевой локации.

## Список параметров

- **`destinationId`** `(LfgDestinationId)` - Идентификатор целевой локации.

## Возвращаемые значения

Возвращает `table` - таблица с полями:

- **`groupQueueTime`** `(number(integer))` - Базовое время (в миллисекундах), отведенное на сбор группы.

- **`timeForDepart`** `(number(integer))` - Фактическое время (в миллисекундах) до предложения отправки группы (даже в неполном составе).

- **`groupStabilizationTime`** `(number(integer))` - Базовое время (в миллисекундах) нахождения собранной группы в LFG до её выкидывания.

## Примеры

### Получение таймеров текущей активности

```lua
local destinationId = lfgLib.GetCurrentDestination()
local destinationsTimers = lfgLib.GetDestinationTimers( destinationId )
```

::: info Описание примера
В примере сначала извлекается идентификатор текущей целевой локации. Если идентификатор успешно получен, запрашивается информация о таймерах для данной локации.
:::

## Смотрите также

- [lfgLib.GetCurrentDestination](/api/category/lfgLib/function.lfgLib.GetCurrentDestination.md)