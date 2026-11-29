---
description: Возвращает полный набор информации, требуемый для отображения предмета в слоте.
---

# itemLib.GetSlotFullInfo

Возвращает полный набор информации, требуемый для отображения предмета в слоте.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetSlotFullInfo( itemId: ObjectId|nil ): table
```

Функция перенесена из скриптов для целей повышения производительности.

## Список параметров

- **`itemId`** `(ObjectId|nil)` - идентификатор предмета

## Возвращаемые значения

Возвращает `table` - набор информации о предмете.

Если аргумент не является валидным идентификатором предмета или произошла внутренняя ошибка, таблица содержит следующие поля:

- **`enabled`** `(boolean)` - `true`

- **`isEmpty`** `(boolean)` - `true`

Иначе таблица содержит следующие поля:

- **`id`** `(number (int32_t))` - переданный ид (== ид предмета)

- **`resourceId`** `(ItemId)` - ресурс предмета

- **`enabled`** `(boolean)` - "Включен" ли предмет. Выключенными считаются только предметы имеющие спелл в состоянии !IsEnabled()

- **`texture`** `(UITextureId)` - текстура иконки

- **`sysName`** `(string)` - системное имя

- **`categotySysName`** `(string)` - системное имя категории

- **`quality`** `(table (qualityInfo))` - таблица описывающая качество (см. `itemLib.GetQuality()`)

- **`level`** `(number(int32_t))` - уровень (только если надо отображать)

- **`stackCount`** `(number(int32_t))` - стаки (только если более 1)

- **`chargesCount`** `(number(int32_t))` - заряды (только если более 0)

- **`cooldown`** `(number(int64_t))` - текущий откат в мс (от спела или стейта, стейт приоритетнее)

- **`duration`** `(number(int64_t))` - общий откат в мс (только если откат от спелла)

- **`prepared`** `(boolean)` - если надо отобразить анимацию prepared

- **`autocast`** `(boolean)` - если надо отобразить рамку autocast

- **`autocastEffect`** `(boolean)` - если рамка autocast должна быть анимирована

- **`locked`** `(boolean)` - если надо отобразить покраску красным (для предмета включена проверка предикатов и предикаты провалены)

- **`sysTLIcon`** `(string)` - Имя иконки в левом верхнем углу. Иконки берутся и State->RelatedTextures->SlotComponents

- **`sysBRIcon`** `(string)` - Имя иконки в правом нижнем углу. Иконки берутся и State->RelatedTextures->SlotComponents

::: warning
Поля, задающиеся только при необходимости, могут быть `nil`.
:::

## Примеры

```lua
local itemSlotInfo = itemLib.GetSlotFullInfo( itemId )
```

## Смотрите также

- [itemLib.GetQuality](/api/category/itemLib/function.itemLib.GetQuality.md)