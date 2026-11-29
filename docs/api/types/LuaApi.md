---
outline: deep
description: В LuaApi используются встроенные Lua типы и пользовательские типы.
---

# Используемые типы в Lua API

## Описание

В LuaApi используются встроенные Lua типы и пользовательские типы. Как правило, пользовательские типы определены в коде. Уточнение: пользовательские типы не обязательно являются `userdata` / `lightuserdata` из Lua, реализация каждого типа описана отдельно.

## Базовые типы Lua

- **`nil`** - отсутствие значения.

- **`number`** - реальные (с плавающей запятой) числа.

- **`number (integer)`** - целое число.

- **`number (enum)`** - перечисление. Константы целочисленные, оговариваются особо в каждом случае.

- **`string`** - встроенная строка Lua. Не локализуемая. Для локализованных строк используется `WString`.

- **`boolean`** - логическое значение `true` или `false`.

- **`table`** - таблица Lua.

- **`userdata`** - позволяет хранить любые пользовательские данные, переданные из C в переменных Lua.

- **`list`** - список значений (конструкция языка, а не тип).

## Пользовательские типы

Различные пользовательские типы, определенные в коде:

### `ObjectId`

Идентификатор объекта (в настоящее время `number (integer)` или `nil`).

---

### `UniqueId`

Уникальный постоянный (кросс-серверный) идентификатор аватара `userdata`.

[<Badge type="tip" text="Pre-Release" />](/changelog/18.0.0.md#18.0.0-UniqueId) - Тип меняется с `userdata` на `number (int64)` во всех связанных API.

---

### [`PersistentId`](/api/types/PersistentId.md)

Серверный (постоянный) идентификатор аватара. Имеет тип `number`.

### [`ResourceId`](/api/types/ResourceId.md)

Группа множественных типов, являющихся идентификаторами ресурсов из базы. Идентификаторы можно сравнивать, используя [ResourceId:IsEqual](/api/category/ResourceId/method.IsEqual.md).

Подробно о группе типов: [ResourceId](/api/types/ResourceId.md)

---

### `Color`

Цвет в виде таблицы с полями `a`, `r`, `g`, `b` типа `number (float)`. Диапазон значений `[0..1]`. Пример: `{ r = 1, g = 0, b = 0, a = 0.2 }`.
    
[<Badge type="success" text="15.0.02.04" />](/changelog/15.0.0.md#15.0.0-LuaApiTypes-Color) - Теперь цвет можно передать не только в виде таблицы, но и в виде числа `0xAA0000FF` или hex-строки `"0xAA0000FF"`.

---

### [`GamePosition`](/api/types/GamePosition.md)

Игровые координаты.

---

### [`RelatedTextsLua`](/api/types/RelatedTextsLua.md)

Объект, представляющий собой группу текстовых ресурсов.

---

### [`RelatedTexturesLua`](/api/types/RelatedTexturesLua.md)

Объект, представляющий собой группу текстурных ресурсов.

---

### [`RelatedWidgetsLua`](/api/types/RelatedWidgetsLua.md)

Объект, представляющий собой группу шаблонов виджетов.

---

## Типы виджетов

Различные типы виджетов, определенные в коде:

- **`WidgetsSystemSafe`** - система виджетов в целом.

- **`WidgetSafe`** - базовый тип для виджетов. Можно сравнивать, используя [ResourceId:IsEqual](/api/category/ResourceId/method.IsEqual.md).

- **`ButtonSafe`** - кнопка.

- **`Control3DSafe`** - 3D контрол (кукла и тому подобное).

- **`EditLineSafe`** - строка ввода текста.

- **`FormSafe`** - форма.

- **`PanelSafe`** - панель.

- **`TextViewSafe`** - контрол просмотра текста.

- **`ScrollableContainerSafe`** - контрол для группировки разнородных элементов.

## Работа с текстом

- [WString](/api/types/WString.md) - локализуемая строка.

- [ValuedText](/api/types/ValuedTextLua.md) - размеченный текст с подстановками.

- [ValuedObject](/api/types/ValuedObjectLua.md) - обертка игрового объекта для подстановки в `ValuedText`.