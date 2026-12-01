---
description: Возвращает список ежедневных бонусов ордена.
---

# order.GetVotedBonuses

Возвращает список ежедневных бонусов ордена.

## Описание

```lua
order.GetVotedBonuses(): table
```

Возвращает список ежедневных бонусов ордена. Значения кэшированные. Для обновления требуется вызов `order.RequestOrderInfo`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table` - список ежедневных бонусов ордена.

## Примеры

### Получение списка бонусов

```lua
local bonuses = order.GetVotedBonuses()
```

```lua
table(3) {
    [0] => userdata(OrderBonusId) = {
        order.GetOrderBonusInfo = table(4) {
            ["description"] => WString(72) "Увеличивает количество получаемых в Катакомбах джунов минералов на 400%."
            ["id"] => userdata(OrderBonusId) = *RECURSION*
            ["image"] => userdata(UITextureId) = {}
            ["name"] => WString(14) "Прииски джунов"
        }
    }
    [1] => userdata(OrderBonusId) = {
        order.GetOrderBonusInfo = table(4) {
            ["description"] => WString(91) "Увеличивает количество амальгамы и отметок достижений, получаемых на Арене Cмерти, на 250%."
            ["id"] => userdata(OrderBonusId) = *RECURSION*
            ["image"] => userdata(UITextureId) = {}
            ["name"] => WString(14) "Упоение битвой"
        }
    }
    [2] => userdata(OrderBonusId) = {
        order.GetOrderBonusInfo = table(4) {
            ["description"] => WString(51) "Увеличивает количество получаемой амальгамы на 50%."
            ["id"] => userdata(OrderBonusId) = *RECURSION*
            ["image"] => userdata(UITextureId) = {}
            ["name"] => WString(10) "Дары земли"
        }
    }
}
```

## Смотрите также

- [order.RequestOrderInfo](/api/category/order/function.order.RequestOrderInfo.md)