---
description: Задает для персонажа текущий особый визуальный элемент указанного типа.
---

# avatar.SetRegalia

Задает для персонажа текущий особый визуальный элемент указанного типа.

<Badge type="success" text="18.0.0" />

## Описание

```lua
avatar.SetRegalia( regaliaType: number, regaliaId: TitleId|BannerId|PortraitId|nil )
```

Функция устанавливает особый визуальный элемент (регалию) для аватара. Доступные типы регалий указаны в перечислении `ENUM_PLAYER_REGALIA`.

## Список параметров

- **`regaliaType`** `(number)` - Тип задаваемой регалии (константы из перечисления `ENUM_PLAYER_REGALIA_*`).

- **`regaliaId`** `(TitleId|BannerId|PortraitId|nil)` - Идентификатор регалии соответствующего типа. Для снятия регалии передается `nil`.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Снятие титула

```lua
avatar.SetRegalia( ENUM_PLAYER_REGALIA_TITLE, nil )
```

::: info Описание примера
Снимает установленный титул с персонажа.
:::

## Смотрите также

- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md)
- [EVENT_PLAYER_REGALIA_CHANGED](/api/events/events.EVENT_PLAYER_.md#event-player-regalia-changed)