---
description: Извлекает статистику игрока по рейтинговой арене.
---

# matchMaking.GetRatingPvPScoreByUnitId

Извлекает статистику игрока по рейтинговой арене.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
matchMaking.GetRatingPvPScoreByUnitId( arenaType: number, unitId: ObjectId ): table | nil
```

Функция извлекает и возвращает таблицу с данными рейтинговой статистики игрока на указанной арене. Если информация недоступна или MM активность не поддерживает данный запрос, функция возвращает `nil`.

::: warning Замечание
В некоторых MM активностях функция недоступна. Проверить доступность можно посредством вызова `matchMaking.IsRatingPvPScoreAvailable`.
:::

::: tip Примечание
Для разных типов событий используются разные данные. Например для `HPI` не имеют смысла `over_game` и `wins`, а для поединков `timeSpentMs` и `difficulty`
:::

## Список параметров

- **`arenaType`** `(number(ENUM_RatingArenaType))` - Тип арены.

- **`unitId`** `(ObjectId)` - Идентификатор персонажа.

## Возвращаемые значения

Возвращает `table` | `nil` - таблица с данными рейтинговой статистики, если информация успешно получена.

Поля возвращаемой таблицы:

- **`currentSeason`** `(table)` - Данные по текущему сезону.
    - **`over_game`** `(number)` - Всего игр.

    - **`wins`** `(number)` - Количество побед.

    - **`score`** `(number)` - Счет.

    - **`top`** `(number)` - Место в рейтинге.

    - **`timeSpentMs`** `(number)` - Затраченное время.

    - **`difficulty`** `(table|nil)` - Сложность.
        - **`name`** `(WString)` - Название.

- **`lastSeason`** `(table|nil)` - Данные по прошлому сезону, структура аналогична `currentSeason`.


## Примеры

### Получение позиции в рейтинге

```lua
local ratingInfo = matchMaking.GetRatingPvPScoreByUnitId( ENUM_RatingArenaType_6x6, unitId )
if ratingInfo then
    LogInfo( "Current player position in top 6x6: ", ratingInfo.currentSeason.top )
end
```

## Смотрите также

- [ENUM_RatingArenaType](/api/enums/enums.ENUM_RatingArenaType.md)
- [matchMaking.IsRatingPvPScoreAvailable](/api/category/matchMaking/function.matchMaking.IsRatingPvPScoreAvailable.md)