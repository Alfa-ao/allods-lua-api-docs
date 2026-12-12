---
description: UIRelatedTextures
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIRelatedTextures>
    <Items><!-- Обязательно. UITextureResource[] -->
        <Item>
            <name>Button1</name><!-- Обязательно. string -->
            <textureItem href="UISingleTexture.(UISingleTexture).xdb" /><!-- Обязательно. UITextureItem -->
        </Item>
    </Items>
    <mergePolicy>APPEND_ONLY</mergePolicy><!-- Опционально. 
    enum UIRelatedResourcesMergePolicy - Политика мержа ресурсов при наличии в аддоне 
    более одной группы с одинаковым именем. 
    Значения: APPEND_ONLY, APPEND_AND_REPLACE, DENY. -->
</UIRelatedTextures>
```