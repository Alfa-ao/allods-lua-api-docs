---
description: Изменяет стиль текста.
---

# TextViewSafe:SetTextStyle

Изменяет стиль текста.

[<Badge type="success" text="17.0.01.46" />](/changelog/17.0.0.md#17.0.0-Widget-TextStyle)

## Описание

```lua
TextViewSafe:SetTextStyle( styleTable: table )
```

Описание стиля представлено в `WidgetTextStyle`. Допускается передача частичной таблицы стиля. Поля, не заданные в таблице, остаются без изменений.

::: warning Замечание
Механически работает как переопределение (оверрайд) поля `textStyle` из ресурса виджета.
Изменение приводит к полному пересозданию `RenderValuedText`, не рекомендуется использовать без крайней необходимости.
:::

## Список параметров

- **`styleTable`** `(table)` - Таблица, описывающая стиль. Структура описана в `WidgetTextStyle`.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

```lua
wtTextView:SetTextStyle {
    align = 1,                       -- enum [0:2] <Align>ALIGNY_DEFAULT</Align>
    blendEffect = 2,                 -- enum [0:4] <blendEffect>BLEND_EFFECT_ALPHABLND</blendEffect>
    lineSpacing = 1.5,               -- float <lineSpacing>0</lineSpacing>
    wrapText = true,                 -- bool <wrapText>true</wrapText>
    showClippedSymbol = false,       -- bool <showClippedSymbol>false</showClippedSymbol>
    showClippedLine = true,          -- bool <showClippedLine>true</showClippedLine>
    multiline = true,                -- bool <multiline>false</multiline>
    ellipsis = false,                -- bool <ellipsis>true</ellipsis>
    allowSpacesInLineBegin = false   -- bool <allowSpacesInLineBegin>false</allowSpacesInLineBegin>
}
```

## Смотрите также

- [WidgetTextStyle](/guides/ResourceSystem/WidgetTextView.md)