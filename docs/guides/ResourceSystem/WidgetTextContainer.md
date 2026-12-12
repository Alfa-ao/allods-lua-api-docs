---
description: WidgetTextContainer
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetTextContainer>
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
    <border href="WidgetPanel.(WidgetPanel).xdb" /><!-- Опционально. 
    WidgetPanel - Окно, в котором отображаются добавленные элементы. 
    Если не задано - создается автоматически по размеру контейнера -->
    <elementFixedSize>0</elementFixedSize><!-- Опционально. 
    number - Задает фиксированный размер элемента (отрицательное значение - вычислять динамически). 
    Использовать только для оптимизации в контейнерах с одинаковыми элементами -->
    <elementsInterval>0</elementsInterval><!-- Опционально. 
    number - Интервал между соседними элементами -->
    <elementsLimit>0</elementsLimit><!-- Опционально. 
    number (integer) - Максимальное количество элементов (-1 не ограничено) -->
    <scrollBar href="WidgetGlideScrollBar.(WidgetGlideScrollBar).xdb" /><!-- Опционально. 
    WidgetGlideScrollBar - Элемент для прокрутки содержимого -->
    <widgetsArrangement>WIDGETS_ARRANGEMENT_T2B</widgetsArrangement><!-- Опционально. 
    enum WidgetsArrangement - Порядок добавления элементов
    По умолчанию: WIDGETS_ARRANGEMENT_T2B
    Значения:
        WIDGETS_ARRANGEMENT_T2B - сверху вниз
        WIDGETS_ARRANGEMENT_L2R - слева направо
        WIDGETS_ARRANGEMENT_B2T - снизу вверх
        WIDGETS_ARRANGEMENT_R2L - справа налево -->
    <defaultTag></defaultTag><!-- Опционально. 
    string - Тег подстановки в шаблоне форматирования для WString. 
    Если не задан, то нельзя добавлять WString -->
    <formatFileRef href="TextContainerFormat.txt" /><!-- Опционально. 
    TextFileRef - Шаблон форматирования для WString. 
    Если не задан, то нельзя добавлять WString -->
    <pickObjectsOnly>false</pickObjectsOnly><!-- Опционально. 
    boolean - Кликабельны только объекты в тексте и скролл-бар, 
    но не сам контрол и его запчасти, включая текстовые элементы -->
    <rotateOnLimit>false</rotateOnLimit><!-- Опционально. 
    boolean - При превышении лимита элементов не вызывать ошибку 
    а удалять первый/последний элемент (соответственно при добавлении в конец/начало)
    По умолчанию false. 
    true - нельзя добавлять текст в середину контейнера (метод InsertText) -->
</WidgetTextContainer>
```