---
description: Извлекает информацию об альтернативной цене предмета.
---

# itemLib.GetAlternativePriceInfo

Извлекает информацию об альтернативной цене предмета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetAlternativePriceInfo( itemId: ObjectId ): table|nil
```

Функция возвращает индексированную таблицу с ценами в альтернативных валютах, если предмет имеет стоимость не только в деньгах. Если альтернативная цена отсутствует, функция возвращает `nil`.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` | `nil` - индексированная с `1` таблица цен в альтернативных валютах или `nil`, если альтернативная цена отсутствует.

Каждая цена представлена таблицей со следующими полями:

- **`currencyId`** `(CurrencyId)` - Идентификатор ресурса альтернативной валюты.

- **`value`** `(number(integer))` - Цена в этой валюте.

## Примеры

### Получение альтернативной цены

```lua
local alternativePriceInfo = itemLib.GetAlternativePriceInfo( itemId )
local value = alternativePriceInfo and alternativePriceInfo[1] and alternativePriceInfo[1].value
```

## Смотрите также

- [CurrencyId:GetInfo](/api/category/ResourceId/method.GetInfo.md)