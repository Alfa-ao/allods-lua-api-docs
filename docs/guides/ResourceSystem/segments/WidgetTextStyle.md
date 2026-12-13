```xml
<!-- #region basic-usage -->
	<TextStyle><!-- Опционально. Стиль текста в виджете -->
		<multiline>false</multiline><!-- boolean - многострочный текст. 
		    По умолчанию: false -->
		<wrapText>true</wrapText><!-- 
            boolean - переносить текст на следующую строку, если он не влезает в размеры виджета. 
            Для многострочного текста. 
            По умолчанию: true -->
		<showClippedSymbol>false</showClippedSymbol><!-- 
            boolean - показывать частично видимый символ, если он вылез за границы виджета по ширине. 
            По умолчанию: false -->
		<showClippedLine>true</showClippedLine><!-- 
            boolean - показывать частично видимый символ, если он вылез за границы виджета по высоте. 
            По умолчанию: true -->
		<lineSpacing>0</lineSpacing><!-- 
            number (integer) - фиксированное в пикселах расстояние между строками текста. 
            По умолчанию: 0 - не фиксированное расстояние -->
		<ellipsis>true</ellipsis><!-- 
            boolean - показывать многоточие в конце строки, если текст не влезает по горизонтали. 
            По умолчанию: true -->
        <allowSpacesInLineBegin>false</allowSpacesInLineBegin><!-- 
            boolean - убирать пробельные символы в начале текста.
            По умолчанию: false -->
		<Align>ALIGNY_DEFAULT</Align><!-- number (enum AlignY) - выравнивание текста по вертикали. 
            По умолчанию: ALIGNY_DEFAULT 
            Значения:
                ALIGNY_DEFAULT - по умолчанию (по верхнему краю). 
                    Может быть переопределено в тексте с помощью aligny
                ALIGNY_TOP - по верхнему краю
                ALIGNY_MIDDLE - посередине
                ALIGNY_BOTTOM - по нижнему краю -->
        <blendEffect>BLEND_EFFECT_ALPHABLND</blendEffect><!-- 
            number (enum BLEND_EFFECT_...) - Определяет способ наложения текстур.
            По умолчанию: BLEND_EFFECT_ALPHABLND
            Значения:
                BLEND_EFFECT_ALPHABLND - Альфа-смешивание.
                BLEND_EFFECT_HIGHLIGHT - Подсветка.
                BLEND_EFFECT_ADD - Добавление.
                BLEND_EFFECT_MUL - Умножение.
                BLEND_EFFECT_REPLACE - Замена. -->
	</TextStyle>
<!-- #endregion basic-usage -->
```