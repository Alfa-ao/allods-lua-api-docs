---
description: Открывает аукцион.
---

# auction.Open

Открывает аукцион.

<Badge type="success" text="18.0.0" />

## Описание

```lua
auction.Open( auctionId: AuctionId )
```

Функция требует активного взаимодействия с аукционером, предоставляющим доступ к данному аукциону. При изменении состояния аукциона приходит событие `EVENT_AUCTION_CHANGED`.

## Список параметров

- **`auctionId`** `(AuctionId)` - идентификатор ресурса аукциона.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Открытие аукциона

```lua
local interactorInfo = avatar.GetInteractorInfo()
if interactorInfo and interactorInfo.isAuction and interactorInfo.auctions[ 1 ] then
    auction.Open( interactorInfo.auctions[ 1 ] )
end
```

::: info Описание примера
Получает информацию о текущем взаимодействии и открывает первый доступный аукцион при наличии соответствующих данных.
:::

## Смотрите также

- [avatar.GetInteractorInfo](/api/category/avatar/function.avatar.GetInteractorInfo.md)
- [auction.Close](/api/category/auction/function.auction.Close.md)
- [auction.GetCurrentState](/api/category/auction/function.auction.GetCurrentState.md)
- [EVENT_AUCTION_CHANGED](/api/events/events.EVENT_AUCTION_.md#event-auction-changed)