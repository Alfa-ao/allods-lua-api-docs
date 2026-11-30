---
description: Возвращает информацию о ранге в гильдии.
---

# guild.GetRankInfo

Возвращает информацию о ранге в гильдии.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetRankInfo( rank: number|RankId ): table|nil
```

Функция возвращает таблицу с информацией о ранге в гильдии или `nil` в случае возникновения ошибки.

## Список параметров

- **`rank`** `(number(int32_t)|RankId)` - ранг игрока.

## Возвращаемые значения

Возвращает `table` или `nil` в случае ошибки.

- **`sysName`** `(string)` - Служебное название ранга.

- **`name`** `(WString)` - Локализованное название ранга.

- **`description`** `(WString)` - Локализованное описание ранга.

- **`resource`** `(RankId)` - ?

Нижеследующие поля заполняются только если функция вызвана по числовому id

- **`rank`** `(number(integer))` - Числовое значение ранга.

- **`rights`** `(table (hash_set<GUILD_MEMBER_RIGHT>))` - права имеющиеся у ранга, ключ - право, значение true.

## Примеры

### Получение и вывод названия ранга

```lua
local rank = guild.GetRank( memberName )
local rankInfo = guild.GetRankInfo( rank )
if rankInfo then
    LogInfo( "name: ", rankInfo.name )
end
```

::: info Описание примера
В примере сначала получается числовой ранг игрока по его имени с помощью `guild.GetRank`. Затем запрашивается подробная информация о ранге через `guild.GetRankInfo`. Если информация успешно получена, в лог выводится локализованное название ранга.
:::

## Смотрите также

- [guild.GetRank](/api/category/guild/function.guild.GetRank.md)
- [GUILD_MEMBER_RIGHT](/api/constants/constants.GUILD_MEMBER_RIGHT.md)