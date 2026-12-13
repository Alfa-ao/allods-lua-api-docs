---
description: UIAddon
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIAddon>
    <AutoStart>false</AutoStart><!-- Опционально. 
        boolean - Автоматически запускать аддон, игнорируется для пользовательских аддонов -->
    <Form href="WidgetForm.(WidgetForm).xdb" /><!-- Опционально. 
        WidgetForm - Форма аддона для реализации GUI. -->
    <Name>SimpleName</Name><!-- Обязательно. 
        string - Системное имя аддона, обязано быть уникальным в рамках стейта. -->
    <userAddonInfo><!-- Опционально. 
        UserAddonInfo - Дополнительная информация о пользовательском аддоне, 
            игнорируется во встроенных аддонах -->
        <name href="AddonName.txt" /><!-- Опционально. TextFileRef - Название аддона -->
        <description href="AddonDescription.txt" /><!-- Опционально. 
            TextFileRef - Описание аддона -->
        <license href="" /><!-- Опционально. TextFileRef - Лицензия аддона -->
        <sourceLink href="" /><!-- Опционально. TextFileRef - Источник аддона -->
        <supportLink href="" /><!-- Опционально. TextFileRef - Ссылка на поддержку аддона -->
        <author>Author</author><!-- Опционально. string - Автор аддона -->
        <version>1.0.0</version><!-- Опционально. string - Версия аддона -->
        <apiVersion>-1</apiVersion><!-- Опционально. 
            number (integer) - Совместимая версия API аддона
            По умолчанию: -1 -->
        <buildTime>0</buildTime><!-- Опционально. 
            number (int64) - Время сборки аддона -->
        <useCommonScripts>false</useCommonScripts><!-- Опционально. 
            boolean - Загружать системные CoreScriptsUserMods -->
    </userAddonInfo>
    <ScriptFileRefs><!-- Обязательно. 
        LuaFileRef[] - Список скриптов аддона, загружаются в указанном порядке -->
        <Item href="/Mods/SampleCommon/CoreScripts/AddonBase.lua" />
        <Item href="Scripts/Main.lua" />
    </ScriptFileRefs>
    <soundsGroups><!-- Опционально. UIRelatedSoundsGroup[] - Связанные звуковые группы -->
        <Item>
            <groupName>common</groupName><!-- Обязательно. string-->
            <sounds href="UIRelatedSounds.(UIRelatedSounds).xdb" /><!-- Обязательно. 
                UIRelatedSounds -->
        </Item>
    </soundsGroups>
    <styleSheets><!-- Опционально. WidgetCss[] - Селекторы (стилизация) -->
        <Item href="WidgetCss.(WidgetCss).xdb" />
    </styleSheets>
    <textsGroups><!-- Опционально. 
        UIRelatedTextsGroup[] - Связанные текстовые группы -->
        <Item>
            <groupName>common</groupName><!-- Обязательно. string -->
            <texts href="UIRelatedTexts.(UIRelatedTexts).xdb" /><!-- Обязательно. 
                UIRelatedTexts -->
        </Item>
    </textsGroups>
    <texturesGroups><!-- Опционально. 
        UIRelatedTexturesGroup[] - Связанные текстурные группы -->
        <Item>
            <groupName>common</groupName><!-- Обязательно. string -->
            <textures href="UIRelatedTextures.(UIRelatedTextures).xdb" /><!-- Обязательно. 
                UIRelatedTextures -->
        </Item>
    </texturesGroups>
    <widgetGroups><!-- Опционально. UIRelatedWidgetsGroup[] - Связанные группы виджетов -->
        <Item>
            <groupName>common</groupName><!-- Обязательно. string -->
            <widgets href="UIRelatedWidgets.(UIRelatedWidgets).xdb" /><!-- Обязательно. 
                UIRelatedWidgets -->
        </Item>
    </widgetGroups>
</UIAddon>
```