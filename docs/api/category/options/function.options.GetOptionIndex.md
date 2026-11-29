---
description: Возвращает номер варианта опции (baseIndex).
---

# options.GetOptionIndex

Возвращает номер варианта опции (baseIndex).

[<Badge type="success" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-options.IsOptionEnabled)

## Описание

```lua
options.GetOptionIndex( id: ObjectId | string ): number
```

Функция возвращает номер варианта опции (baseIndex).

::: warning Замечание
Функция предназначена только для опций типов `UI_OPTION_DATA_DISCRETE` и `UI_OPTION_DATA_DISCRETE_FLOAT`. Для опций типа `UI_OPTION_DATA_BOOLEAN` необходимо использовать функцию `options.IsOptionEnabled`.
:::

## Список параметров

- **`id`** `(ObjectId|string)` - Идентификатор опции.

## Возвращаемые значения

Возвращает `number` - номер варианта опции.

## Примеры

### Проверка номера варианта опции

```lua
if options.GetOptionIndex( id ) == 2 then -- (HELP) 2 ?
    -- ...
end
```

## Смотрите также

- [options.IsOptionEnabled](/api/category/options/function.options.IsOptionEnabled.md)
- [UI_OPTION_DATA_*] (HELP)
- [options.GetOptionInfo](/api/category/options/function.options.GetOptionInfo.md)