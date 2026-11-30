---
description: Извлекает информацию о привязке предмета.
---

# itemLib.GetBindingInfo

Извлекает информацию о привязке предмета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetBindingInfo( itemId: ObjectId ): table
```

Функция извлекает и возвращает таблицу с информацией о привязке указанного предмета.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` с полями:

- **`isBound`** `(boolean)` - Флаг, указывающий на привязку предмета к аватару.

- **`binding`** `(number(ITEM_BINDING_*))` - Тип привязки предмета к аватару.

- **`guildBound`** `(number(int64)|nil)` - Идентификатор гильдии, к которой привязан предмет.

- **`bindDescription`** `(WString|nil)` - Специальный вопрос, отображаемый перед привязыванием предмета.

## Примеры

### Получение описания привязки

```lua
local itemBinding = itemLib.GetBindingInfo( itemId )
local bindDescription = itemBinding.bindDescription
```

## Смотрите также

- [ITEM_BINDING_...](/api/constants/constants.ITEM_BINDING.md)