---
description: Возвращает текущее расположение виджета в абсолютных координатах (в пикселях).
---

# WidgetSafe:GetRealRect

Возвращает текущее расположение виджета в абсолютных координатах (в пикселях).

<Badge type="warning" text="18.0.0" />

## Описание

```lua
WidgetSafe:GetRealRect(): table
```

Функция возвращает таблицу с текущим расположением виджета в абсолютных координатах (в пикселях).

::: tip Примечание
Если виджет не репозиционирован (в следствии использования флагов `skipReposition`), то результат не определен.
:::

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table` - таблица с координатами и размерами виджета:

- **`x1`** `(number)` - координата левого края виджета.

- **`y1`** `(number)` - координата верхнего края виджета.

- **`x2`** `(number)` - координата правого края виджета.

- **`y2`** `(number)` - координата нижнего края виджета.

- **`x`** `(number)` - ширина виджета (x2-x1).

- **`y`** `(number)` - высота виджета (y2-y1).

## Примеры

### Получение координат и позиционирование тултипа

```lua
local rect = wtItem:GetRealRect()

local place = wtTooltip:GetPlacementPlain()
place.alignX = WIDGET_ALIGN_LOW_ABS
place.alignY = WIDGET_ALIGN_LOW_ABS
place.posX = params.rect.x1
place.posY = params.rect.y1
wtTooltip:SetPlacementPlain( place )
```

## Смотрите также

- [WidgetSafe:GetPlacementPlain](method.GetPlacementPlain.md)
- [WidgetSafe:SetPlacementPlain](method.SetPlacementPlain.md)