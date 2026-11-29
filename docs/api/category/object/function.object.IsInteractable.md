---
description: Проверяет возможность взаимодействия с объектом.
---

# object.IsInteractable

Проверяет возможность взаимодействия с объектом.

<Badge type="success" text="18.0.0" />

## Описание

```lua
object.IsInteractable( objectId: ObjectId ): boolean
```

Проверяет состояние объекта, его видимость, расстояние до аватара и прочие параметры.

::: warning Замечание
Из наличия возможности не следует наличие доступных взаимодействий. Для полной проверки используется функция `object.GetInteractorInfo`.
:::

## Список параметров

- **`objectId`** `(ObjectId)` - Идентификатор объекта.

## Возвращаемые значения

Возвращает `boolean` - возможность взаимодействия с объектом.

## Примеры

### Проверка взаимодействия

```lua
if object.IsInteractable( objectId ) and object.GetInteractorInfo( objectId ).hasInteraction then
    avatar.StartInteract( objectId )
end
```

::: info Описание примера
Пример проверяет возможность взаимодействия и наличие доступных опций перед началом взаимодействия с объектом.
:::

## Смотрите также

- [object.GetInteractorInfo](/api/category/object/function.object.GetInteractorInfo.md)