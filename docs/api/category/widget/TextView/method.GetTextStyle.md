---
description: Возвращает стиль текста.
---

# TextViewSafe:GetTextStyle

Возвращает стиль текста.

[<Badge type="success" text="17.0.01.46" />](/changelog/17.0.0.md#17.0.0-Widget-TextStyle)

## Описание

```lua
TextViewSafe:GetTextStyle(): table
```

Функция возвращает таблицу, описывающую стиль текста. Описание структуры стиля содержится в `WidgetTextStyle`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table` - таблица, описывающая стиль текста.

## Примеры

### Получение стиля текста

```lua
LogInfo( wtTextView:GetTextStyle() )
--[[ 
    align = 1,                       -- enum [0:2] <Align>ALIGNY_DEFAULT</Align>
    blendEffect = 2,                 -- enum [0:4] <blendEffect>BLEND_EFFECT_ALPHABLND</blendEffect>
    lineSpacing = 1.5,               -- float <lineSpacing>0</lineSpacing>
    wrapText = true,                 -- bool <wrapText>true</wrapText>
    showClippedSymbol = false,       -- bool <showClippedSymbol>false</showClippedSymbol>
    showClippedLine = true,          -- bool <showClippedLine>true</showClippedLine>
    multiline = true,                -- bool <multiline>false</multiline>
    ellipsis = false,                -- bool <ellipsis>true</ellipsis>
    allowSpacesInLineBegin = false   -- bool <allowSpacesInLineBegin>false</allowSpacesInLineBegin>
 ]]
```

## Смотрите также

- [WidgetTextStyle](/guides/ResourceSystem/WidgetTextView.md)