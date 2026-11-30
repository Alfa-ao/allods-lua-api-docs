---
description: Описание расположение виджета в скрипте - таблица с полями
---

# WidgetPlacementLua

Описание расположение виджета в скрипте - таблица с полями

```
sizingX  / sizingY:  number (enum) - тип масштабирования (задается только в ресурсе, изменение в рантайме запрещено)
alignX   / alignY:   number (enum) - тип выравнивания
sizeX    / sizeY:    number (float) - размер (примечание 1)
posX     / posY:     number (float) - смещение относительно родителя по левому / верхнему краю (примечание 1)
highPosX / highPosY: number (float) - смещение относительно родителя по правому / нижнему краю (примечание 1)
minSizeX / minSizeY  number (float) - минимальный размер виджета (примечание 2)
maxSizeX / maxSizeY  number (float) - максимальный размер виджета (примечание 2)
```

Примечание 1: Логика зависит от типа масштабирования и выравнивания, подробнее смотри в `WidgetPlacementXY`

Примечание 2: Используется только для виджетов с `WIDGET_SIZING_INTERNAL` или `WIDGET_SIZING_CHILDREN`, в иных случаях `nil`

Про типы масштабирования и выравнивания смотреть `WidgetPlacementXY`

Валидность значений в геттерах / сеттерах. Если в описании API явно не указано иное, то при указанных условиях геттеры могут выдавать недействительные значения а сеттеры игнорировать поля

```lua
table(WidgetPlacementLua:10) {
    -- Тип выравнивания.
    -- Значения: number (WIDGET_ALIGN_LOW(0) | WIDGET_ALIGN_HIGH(1) | WIDGET_ALIGN_CENTER(2) | WIDGET_ALIGN_BOTH(3) | WIDGET_ALIGN_LOW_ABS(4))
    -- По умолчанию (alignX / alignY): number(WIDGET_ALIGN_LOW(0)) 
    ["alignX"] => number(WIDGET_ALIGN_LOW(0)) 
    ["alignY"] => number(WIDGET_ALIGN_LOW(0))
    
    -- Смещение относительно родителя (или ребенка при WIDGET_SIZING_CHILDREN) по ПРАВОМУ / НИЖНЕМУ краю.
    -- Значения: number (float)
    -- Смещение (highPosX / highPosY) действует только при значении (alignX / alignY): WIDGET_ALIGN_HIGH(1) или WIDGET_ALIGN_BOTH(3)
    -- По умолчанию (highPosX / highPosY): number(0)
    ["highPosX"] => number(0)
    ["highPosY"] => number(0)
    
    -- Смещение относительно родителя (или ребенка при WIDGET_SIZING_CHILDREN) по ЛЕВОМУ / ВЕРХНЕМУ краю.
    -- Значения: number (float)
    -- Игнорируется при выравнивании (alignX / alignY): WIDGET_ALIGN_HIGH(1)
    -- По умолчанию (posX / posY): number(0)
    ["posX"] => number(0)
    ["posY"] => number(0)
    
    -- Размер ширины и высоты виджета.
    -- Значения: number (float)
    -- Игнорируется при выравнивании (alignX / alignY): WIDGET_ALIGN_BOTH(3)
    -- Игнорируется при масштабировании (sizingX / sizingY): WIDGET_SIZING_INTERNAL(1) или WIDGET_SIZING_CHILDREN(2)
    -- По умолчанию (sizeX / sizeY): number(0)
    ["sizeX"] => number(0)
    ["sizeY"] => number(0)
    
    -- Тип масштабирования.
    -- Значения: number (WIDGET_SIZING_DEFAULT(0) | WIDGET_SIZING_INTERNAL(1) | WIDGET_SIZING_CHILDREN(2))
    -- По умолчанию (sizingX / sizingY): number (WIDGET_SIZING_DEFAULT(0))
    ["sizingX"] => number(WIDGET_SIZING_DEFAULT(0))
    ["sizingY"] => number(WIDGET_SIZING_DEFAULT(0))
    
    
    
    -- При WIDGET_SIZING_INTERNAL или WIDGET_SIZING_CHILDREN
    ["minSizeX"] => number(0)
    ["minSizeY"] => number(0)
    ["maxSizeX"] => number(0)
    ["maxSizeY"] => number(0)
}
```