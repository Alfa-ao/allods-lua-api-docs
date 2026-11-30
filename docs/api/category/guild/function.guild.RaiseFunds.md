---
description: Объявляет сбор в гильдейском банке.
---

# guild.RaiseFunds

Объявляет сбор в гильдейском банке.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.RaiseFunds( sum: number, comment: WString, ranks: table, tabards: table )
```

Объявление сбора в гильдейском банке.

## Список параметров

- **`sum`** `(number(integer))` - сумма сбора в меди.

- **`comment`** `(WString)` - комментарий при объявлении сбора.

- **`ranks`** `(table[1] of RankId(ResourceId))` - ранги гильдии, носители которых попали в транзакцию. Индексировано с `1`. Может быть пустым.

- **`tabards`** `(table[1] of number(ENUM_TabardType_*))` - накидки гильдии, носители которых попали в транзакцию. Индексировано с `1`. Может быть пустым.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Объявление сбора

```lua
guild.RaiseFunds( 10000, comment, {}, {} )
```

## Смотрите также

- [ENUM_TabardType](/api/enums/enums.ENUM_TabardType.md)