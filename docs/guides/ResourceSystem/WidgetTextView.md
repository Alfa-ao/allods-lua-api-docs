---
description: WidgetTextView
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetTextView>
<!--@include: @/guides/ResourceSystem/segments/Name.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Header.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Priority.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Children.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetLayer.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/UISingleTexture.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetPlacementXY.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/WidgetSoundBase.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Visible.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/Enabled.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/TabOrder.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/TransparentInput.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/PickChildrenOnly.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/IgnoreDblClick.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/fade.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/clipContent.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/forceWheel.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionOnPointing.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionWheelDown.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/reactionWheelUp.md#basic-usage-->
<!--@include: @/guides/ResourceSystem/segments/bindSections.md#basic-usage-->

<!--@include: @/guides/ResourceSystem/segments/WidgetTextStyle.md#basic-usage-->
    <minWidth>0</minWidth><!-- Опционально. 
    number - минимальная ширина виджета при переразмеривании. 
    По умолчанию: 0.0f -->
	<maxWidth>0</maxWidth><!-- Опционально. 
    number - максимальная ширина виджета при переразмеривании. 
    По умолчанию: 0.0f -->
    <DefaultTag></DefaultTag><!-- Опционально. 
    string - тег по-умолчанию. 
    Используется для удобства, если формат текста подразумевает 
    использование только одного значения подстановки. -->
    <FormatFileRef href="TextViewFormat.txt" /><!-- Опционально. 
    TextFileRef - ссылка на текстовый файл. 
    Если внутри файла правильно отформатированный XHTML документ, 
        то текстовый виджет будет содержать ValuedText, 
        иначе простой WString -->
    <TextValues><!-- Опционально. 
    WidgetTextTaggedValue[] - список подстановочных значений по умолчанию. -->
        <Item>
            <Tag>AVATAR_ITEM_TAKEN</Tag><!-- Опционально. string -->
            <TagValueFileRef href="AVATAR_ITEM_TAKEN.txt" /><!-- Опционально. TextFileRef -->
        </Item>
    </TextValues>
    <pickObjectsOnly>false</pickObjectsOnly><!-- Опционально. 
    boolean - Кликабельны только объекты ValuedObject в тексте, но не сам контрол. -->
    <isHtmlEscaping>false</isHtmlEscaping><!-- Опционально. 
    boolean - эскейпинг вводимого через SetVal текста. 
    Позволяет обрабатывать ввод теста с переносами строк, предотвращает HTML-вандализм. 
    По умолчанию: false -->
</WidgetTextView>
```