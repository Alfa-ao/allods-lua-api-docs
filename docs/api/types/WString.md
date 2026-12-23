---
description: Локализуемая строка. Специальный вариант userdata, имя метатаблицы WString, неиндексируемая userdata. Все методы имеют lua error handling (большая часть API имеет game error handling)
---

# WString

Локализуемая строка. Специальный вариант userdata, имя метатаблицы `WString`, неиндексируемая `userdata`. Все методы имеют lua error handling (большая часть API имеет game error handling)

Перегруженные операции


- `==, ~=` - сравнение с любой переменной, равенство выполнится тогда и только тогда когда сравнение идет с другим `WString` и они равны по значению.

- `<, >, <=, >=` - лексикографическое сравнение двух `WString`, при попытке сравнения с другим типом данных - ошибка.

- `#` - взятие длины `WString`.

- `WString .. string` - конкатенация, поддерживается конкатенация с `WString`, `string`. Например:
    
    ```lua
    local i = 1
    local objectName = object.GetName( actionInfo.objectId )
	data = tostring( i ) .. ",{" .. objectName .. "}"
    
    -- Результат data: 
    WString(14) "1,{ИмяОбъекта}"
    ```
    
    Т.е. вовсе необязательно конвертировать тип `WString` в `string` для объединения.

    ::: warning {no-title}
    При попытке конкатенации с любым другим типом данных, будет получена ошибка.
    :::

### Смотрите также

- [common.GetEmptyWString](/api/category/common/function.common.GetEmptyWString.md)
