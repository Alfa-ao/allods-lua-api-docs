---
description: Проверяет возможность обмена предмета на бирже наград.
---

# itemLib.GetExchangeInfo

Проверяет возможность обмена предмета на бирже наград.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetExchangeInfo( itemId: ObjectId ): table
```

Функция возвращает таблицу с информацией о возможности обмена предмета на бирже наград.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица с информацией об обмене.

- **`isRewardsExchange`** `(boolean)` - `true`, если такой предмет есть на бирже.

- **`canExchange`** `(boolean)` - `true`, если предмет можно продать на биржу.

## Примеры

### Проверка возможности обмена

```lua
local info = itemLib.GetExchangeInfo( itemId )
if info.isRewardsExchange then
    LogInfo( "Обмен возможен" )
end
```