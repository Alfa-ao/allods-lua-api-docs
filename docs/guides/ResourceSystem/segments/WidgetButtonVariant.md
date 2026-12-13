```xml
<!-- #region basic-usage -->
    <Variants><!-- Опционально. WidgetButtonVariant[] -->
        <Item>
            <TextFileRef href="" /><!-- Опционально. 
                TextFileRef - Текст кнопки без оформления -->
            <LayerHighlight href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - Слой с текстурой подсветки, 
                    накладываемый на кнопку при наведении на нее курсора мыши. -->
            <PushedOffset x="0" y="0" /><!-- Опционально. 
                Параметр задает смещение надписи на кнопке в нажатом состоянии. -->
            <StateNormal><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="NormalFormat.txt" /><!-- Опционально. 
                    TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                    WidgetLayer - основная текстура -->
            </StateNormal>
            <StateDisabled><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                    TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                    WidgetLayer - основная текстура -->
            </StateDisabled>
            <StateHighlighted><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="HighlightedFormat.txt" /><!-- Опционально. 
                    TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                    WidgetLayer - основная текстура -->
            </StateHighlighted>
            <StatePushed><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                    TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                    WidgetLayer - основная текстура -->
            </StatePushed>
            <StatePushedHighlighted><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="PushedHighlightedFormat.txt" /><!-- Опционально. 
                    TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                    WidgetLayer - основная текстура -->
            </StatePushedHighlighted>
            <Reaction></Reaction><!-- Опционально. 
                string - Идентификатор реакции на нажатие левой кнопки мыши. 
                (for left mouse button down/up) -->
            <ReactionOnUp>false</ReactionOnUp><!-- Опционально. boolean -->
            <ReactionRightClick></ReactionRightClick><!-- Опционально. 
                string - Reaction for right mouse button down/up -->
            <reactionDblClick></reactionDblClick><!-- Опционально. 
                string - Reaction for left mouse button double-click (if not ignored at all) -->
            <reactionWheelClick></reactionWheelClick><!-- Опционально. 
                string - Reaction for wheel click -->
            <soundOver href="UIWidgetSound.(UIWidgetSound).xdb" /><!-- Опционально. 
                WidgetSoundBase - Звук, воспроизводимый при наведении на кнопку -->
            <soundPress href="UIWidgetSound.(UIWidgetSound).xdb" /><!-- Опционально. 
                WidgetSoundBase - Звук, воспроизводимый при нажатии на кнопку -->
        </Item>
    </Variants>
<!-- #endregion basic-usage -->
```