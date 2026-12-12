---
description: Информирует о текущем состоянии аукциона.
---

# auction.GetCurrentState

Информирует о текущем состоянии аукциона.

<Badge type="success" text="18.0.00.26" />

## Описание

```lua
auction.GetCurrentState(): table
```

Функция возвращает информацию о текущем состоянии аукциона. При изменении состояния аукциона приходит событие `EVENT_AUCTION_CHANGED`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает таблицу `table`:

- **`isAvailable`** `(boolean)` - `true`, если можно открыть какой-нибудь аукцион (есть активное взаимодействие с аукционером).

- **`isOpen`** `(boolean)` - `true`, если в данный момент открыт какой-либо аукцион.

- **`id`** `(AuctionId|nil)` - Индентификатор ресурса текущего открытого аукциона, если имеется.

## Примеры

```lua
LogInfo( auction.GetCurrentState() )
```

## Смотрите также

- [auction.Open](/api/category/auction/function.auction.Open.md)
- [auction.Close](/api/category/auction/function.auction.Close.md)
- [EVENT_AUCTION_CHANGED](/api/events/events.EVENT_AUCTION_.md#event-auction-changed)