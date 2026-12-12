---
description: UIRelatedSounds
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIRelatedSounds>
    <Items><!-- Обязательно. UISoundResource[] -->
        <Item>
            <name>Sound1</name><!-- Обязательно. string -->
            <resource><!-- Обязательно. Sound2D -->
                <name>SoundExample/Sound1</name><!-- Обязательно. 
                string - FMOD Sound Event(with group path) -->
                <project href="FMODProject.(FMODProject).xdb" /><!-- Обязательно. 
                FMODProject - Reference to FMOD Project -->
            </resource>
        </Item>
    </Items>
    <mergePolicy>APPEND_ONLY</mergePolicy><!-- Опционально. 
    enum UIRelatedResourcesMergePolicy - Политика мержа ресурсов при наличии в аддоне 
    более одной группы с одинаковым именем. 
    Значения: APPEND_ONLY, APPEND_AND_REPLACE, DENY. -->
</UIRelatedSounds>
```