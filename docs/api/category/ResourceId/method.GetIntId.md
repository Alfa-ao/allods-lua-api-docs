---
description: Возвращает постоянный числовой идентификатор для сериализуемого ресурса.
---

# ResourceId:GetIntId

Возвращает постоянный числовой идентификатор для сериализуемого ресурса.

<Badge type="success" text="18.0.0" />

## Описание

```lua
ResourceId:GetIntId()
```

Функция возвращает постоянный числовой идентификатор для сериализуемого ресурса. Метод доступен для всех типов `ResourceId`. Не все типы ресурсов имеют числовой идентификатор, при отсутствии возвращается `nil`.

::: tip Совет
Эквивалентно функции `common.GetIntIdFromResource( resourceId )`.
:::

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `number` | `nil` - числовой идентификатор ресурса (при наличии).

## Примеры

### Получение идентификатора

```lua
local resourceIntId = resourceId:GetIntId()
if resourceIntId then
    LogInfo( "Resource id:", resourceIntId )
else
    LogInfo( "No resource id" )
end
```

## Смотрите также

- [common.GetIntIdFromResource](/api/category/common/function.common.GetIntIdFromResource.md)