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
```

## Смотрите также

- [WidgetTextStyle](/articles/WidgetTextStyle.md)