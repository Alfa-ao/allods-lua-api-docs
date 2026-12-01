## EVENT_TUTORIAL_REQUEST

### Описание

```
EVENT_TUTORIAL_REQUEST
```

Событие присылается при инициировании показа обучения.

### Список параметров

- **`id`** `(TutorialId)` - Идентификатор обучения.

---

## EVENT_TUTORIAL_SEARCH_RESULT

### Описание

```
EVENT_TUTORIAL_SEARCH_RESULT
```

Событие присылается при выдаче результатов поиска обучения. Результат вызова [tutorialLib.SearchTutorial( request )](/api/category/tutorialLib/function.tutorialLib.SearchTutorial.md).

### Список параметров

- **`id`** `(TutorialId)` - Идентификатор обучения.

- **`request`** `(WString)` - Исходный запрос.

- **`tutorials`** `(table of TutorialId)` - Список идентификаторов обучения, удовлетворяющих запросу.

- **`categories`** `(table of TutorialCategoryId)` - Список идентификаторов категорий обучения, удовлетворяющих запросу.