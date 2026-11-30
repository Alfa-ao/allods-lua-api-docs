---
description: Задает новое расположение виджета.
---

# WidgetSafe:SetPlacementPlain

Задает новое расположение виджета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
WidgetSafe:SetPlacementPlain( placement: table, skipReposition: boolean|nil )
```

Задание нового расположения виджета путем передачи полной или неполной таблицы `WidgetPlacement`.

## Список параметров

- **`placement`** `(table(WidgetPlacement))` - таблица, описывающая новое положение виджета.

- **`skipReposition`** `(boolean|nil)` - если `true`, то только обновить значения и не производить непосредственную репозицию.
    - Примечание: До непосредственной репозиции виджет будет в неконсистентном состоянии.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Установка частичного расположения

```lua
wtActionButton:SetPlacementPlain( { posY = 93 } )
```