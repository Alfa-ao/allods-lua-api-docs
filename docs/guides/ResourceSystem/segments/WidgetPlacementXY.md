```xml
<!-- #region basic-usage -->
    <Placement><!-- Опционально. WidgetPlacementXY -->
        <QuantumScale>false</QuantumScale><!-- Опционально. 
		boolean - скалировать ли виджет стипенчато при изменении размеров окна. 
        Поскольку шрифты могут быть четкими только при отображении пиксель в пиксель, 
            их размер можно менять только дискретно, по целым числам. 
            Соответственно, для сохранения пропорций контролов последние 
            также должны менять свои размеры дискретно. 
        По умолчанию: false. -->
        <sizingWidgets><!-- Опционально. 
        Widget[] - Виджеты, по которым считается размер (используется в случае WIDGET_SIZING_CHILDEN) -->
            <Item href="WidgetPanel.(WidgetPanel).xdb" />
        </sizingWidgets>
        <X><!-- Опционально. WidgetPlacement -->
            <Align>WIDGET_ALIGN_LOW</Align><!-- Опционально. 
            enum WidgetAlign - Выравнивание виджета 
            Значения: 
                WIDGET_ALIGN_LOW, WIDGET_ALIGN_HIGH, 
                WIDGET_ALIGN_CENTER, WIDGET_ALIGN_BOTH, WIDGET_ALIGN_LOW_ABS. -->
            <HighPos>0</HighPos><!-- Опционально. 
            number - Смещение конечной позиции -->
            <MaxSize>0</MaxSize><!-- Опционально. 
            number - Максимальный размер виджета. 
            При 0 не ограничен. 
            Не поддерживается при Align = WIDGET_ALIGN_BOTH. -->
            <MinSize>0</MinSize><!-- Опционально. 
            number - Минимальный размер виджета. 
            Не поддерживается при Align = WIDGET_ALIGN_BOTH. -->
            <Pos>0</Pos><!-- Опционально. 
            number - Смещение начальной позиции -->
            <Size>0</Size><!-- Опционально. 
            number - Исходный размер виджета. -->
            <Sizing>WIDGET_SIZING_DEFAULT</Sizing><!-- Опционально. 
            enum WidgetSizing - Способ преобразования размеров 
            Значения: 
                WIDGET_SIZING_DEFAULT, WIDGET_SIZING_INTERNAL, WIDGET_SIZING_CHILDREN. -->
        </X>
        <Y><!-- Опционально. WidgetPlacement -->
            <Align>WIDGET_ALIGN_LOW</Align><!-- Опционально. 
            enum WidgetAlign - Выравнивание виджета 
            Значения: 
                WIDGET_ALIGN_LOW, WIDGET_ALIGN_HIGH, 
                WIDGET_ALIGN_CENTER, WIDGET_ALIGN_BOTH, WIDGET_ALIGN_LOW_ABS. -->
            <HighPos>0</HighPos><!-- Опционально. 
            number - Смещение конечной позиции -->
            <MaxSize>0</MaxSize><!-- Опционально. 
            number - Максимальный размер виджета. При 0 не ограничен. 
            Не поддерживается при Align = WIDGET_ALIGN_BOTH. -->
            <MinSize>0</MinSize><!-- Опционально. 
            number - Минимальный размер виджета. 
            Не поддерживается при Align = WIDGET_ALIGN_BOTH. -->
            <Pos>0</Pos><!-- Опционально. 
            number - Смещение начальной позиции -->
            <Size>0</Size><!-- Опционально. 
            number - Исходный размер виджета. -->
            <Sizing>WIDGET_SIZING_DEFAULT</Sizing><!-- Опционально. 
            enum WidgetSizing - Способ преобразования размеров 
            Значения: 
                WIDGET_SIZING_DEFAULT, WIDGET_SIZING_INTERNAL, WIDGET_SIZING_CHILDREN. -->
        </Y>
    </Placement>
<!-- #endregion basic-usage -->
```