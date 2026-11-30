---
description: Возвращает информацию об активации созданных предметов.
---

# itemLib.GetActivationInfo

Возвращает информацию об активации созданных предметов.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetActivationInfo( itemId: ObjectId ): table
```

Функция возвращает таблицу с информацией об активации указанного созданного предмета.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица с информацией об активации предмета.

- **`isInactive`** `(boolean)` - Предмет неактивирован и требует активации.

- **`cost`** `(number(integer)|nil)` - Стоимость активации предмета. Значение `nil` возвращается, если предмет не требует активации или активация бесплатна.

- **`isItemActivator`** `(boolean)` - Предмет является инструментом для активации других предметов.

## Примеры

### Активация предмета с использованием инструмента

```lua
local info = itemLib.GetActivationInfo( instrumentId )
if info.isItemActivator then
    avatar.ActivateItem( itemId, instrumentId )
end
```

::: info Описание примера
В примере запрашивается информация о предмете-инструменте. Если функция возвращает таблицу и поле `isItemActivator` равно `true`, вызывается функция `avatar.ActivateItem` для активации целевого предмета.
:::

## Смотрите также

- [avatar.ActivateItem](/api/category/avatar/function.avatar.ActivateItem.md)
- [avatar.ActivateItemAlternative](/api/category/avatar/function.avatar.ActivateItemAlternative.md)