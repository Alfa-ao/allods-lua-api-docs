---
description: Возвращает список альтернативных персонажей, на которых может переключиться главный игрок.
---

# remort.GetRemortsList

Возвращает список альтернативных персонажей, на которых может переключиться главный игрок.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
remort.GetRemortsList(): table
```

Функция возвращает индексированный с `1` список информации об альтернативных персонажах. Вызов функции допускается только после получения события `EVENT_REMORT_LIST_GAINED`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table of tables` - индексированный с `1` список информации об альтернативных персонажах. Каждая вложенная таблица содержит следующие поля:

- **`id`** `(number(integer))` - серверный идентификатор персонажа

- **`name`** `(WString)` - Имя персонажа.

- **`avatarServerId`** `(number)` - Серверный идентификатор персонажа.

- **`isActive`** `(boolean)` - Флаг, указывающий, является ли персонаж активным в данный момент.

- **`isPrimary`** `(boolean)` - Флаг, указывающий, является ли персонаж главным.

- **`level`** `(number)` - Уровень персонажа.

- **`sysClassName`** `(string|nil)` - Внутрисистемное имя класса персонажа, нелокализуемая строка.

- **`sysRaceName`** `(string|nil)` - Внутрисистемное имя расы персонажа, нелокализуемая строка.

## Примеры

### Получение и перебор списка альтернативных персонажей

```lua
if remort.CanGetRemortsList() then
    for _, remortInfo in ipairs( remort.GetRemortsList() ) do
        LogInfo( remortInfo.id, remortInfo.name )
    end
end
```

## Смотрите также

- [EVENT_REMORT_LIST_GAINED](/api/events/events.EVENT_REMORT_.md#event-remort-list-gained)
- [remort.CanGetRemortsList](/api/category/remort/function.remort.CanGetRemortsList.md)