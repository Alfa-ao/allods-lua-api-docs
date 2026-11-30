---
description: Возвращает полную таблицу WidgetPlacement.
---

# WidgetSafe:GetPlacementPlain

Возвращает полную таблицу WidgetPlacement.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
WidgetSafe:GetPlacementPlain(): table
```

Функция возвращает полную таблицу [WidgetPlacement](/api/types/WidgetPlacementLua.md). Значения всех полей соответствуют заданным в ресурсе виджета или в результате изменении через API. Они могут не совпадать с фактическими. Например для виджета с `sizing == WIDGET_SIZING_INTERNAL` размер может быть задан произвольным, но реальный размер будет вычисляться в зависимости от содержимого. Данная API вернет заданный размер.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table` - таблица, описывающая положение виджета.

## Примеры

### Получение таблицы положения виджета

```lua
local placement = wtActionButton:GetPlacementPlain()
```