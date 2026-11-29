---
description: Возвращает индекс активной вкладки хранилища.
---

# guild.GetStorageActiveTab

Возвращает индекс активной вкладки хранилища.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.GetStorageActiveTab(): number
```

Функция возвращает индекс активной вкладки хранилища.

::: warning Замечание
Хранилище должно существовать и быть открыто.
:::

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

- Возвращает `number` (int32_t) - индекс активной вкладки.

## Примеры

### Вывод индекса активной вкладки хранилища

```lua
if containerLib.IsOpen( ITEM_CONT_GUILD_STORAGE ) then
    LogInfo( "Active tab:", guild.GetStorageActiveTab() )
end
```

::: info Описание примера
Проверка открытия хранилища гильдии через `containerLib.IsOpen` с константой `ITEM_CONT_GUILD_STORAGE`, затем вывод индекса активной вкладки в лог.
:::

## Смотрите также

- [containerLib.IsOpen](/api/category/containerLib/function.containerLib.IsOpen.md)
- [ITEM_CONT_GUILD_STORAGE](/api/constants/constants.ITEM_CONT.md)
