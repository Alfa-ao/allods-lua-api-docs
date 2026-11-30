---
description: Проверяет доступность выбранной роли в поиске группы.
---

# lfgLib.IsRoleAvailable

Проверяет доступность выбранной роли в поиске группы.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
lfgLib.IsRoleAvailable( role: number, onlyActive: boolean|nil ): table
```

Функция возвращает результат проверки доступности выбранной роли в поиске группы.

## Список параметров

- **`role`** `(number(ENUM_LFGRole_*))` - роль в группе.

- **`onlyActive`** `(boolean|nil)` - если `true`, то проверять только текущий активный билд

## Возвращаемые значения

Возвращает `table` - таблицу с полями:

- **`success`** `(boolean)` - `true`, если роль доступна, `false`, если роль недоступна.

- **`requiredSpell`** `(table of tables(SpellId)|nil)` - комбинации ресурсов заклинаний, которые необходимо изучить для того что бы выбранная роль стала доступна

## Примеры

### Проверка доступности роли танка

```lua
local availableTank = lfgLib.IsRoleAvailable( ENUM_LFGRole_Tank )
```

## Смотрите также

- [ENUM_LFGRole](/api/enums/enums.ENUM_LFGRole.md)