<?php


    namespace BotSdk;

    // Базовый класс компонента
    class GsComponent
    {
        public string $type;
        public string|null $Command = null;
    }

// Интерфейс для фоновых контейнеров (документация)
    trait IBacgroundContainer
    {
        public string $BgUrl;
        public string $BgColor;
        public bool $BgPreserveAspect =false;
    }

// Базовый контейнер
    class GsContainer extends GsComponent

    {
        use IBacgroundContainer;

        public string $BgUrl;
        public bool $BgPreserveAspect = false;
        public string $BgColor;
        public array $Items = [];
        public int $Padding = 0;
        public bool $IsExpandWidth = false;
        public bool $IsExpandHeight = false;
        public bool $IsUnlimitSize = false;

        public function __construct() {
            $this->type = 'container';
        }
    }


// Статистика в хедере
        class HeaderStat
        {
            public string $Label;
            public string $IconUrl;
            public int $Value;
        }

// Состояние экрана
        class ScreenState
        {
            public ?string $Title = null;
            public ?string $ImgPath = null;
            public ?string $BackgroundImage = null;
            public array $Buttons = [];
            public array $HeaderStats = [];
            public ?GsContainer $Container = null;

            public function __construct() {
                $this->Container = new ColumnContainer();
                $this->Container->Items = [];
            }

            public function Add(GsComponent $component): void {
                $this->Container->Items[] = $component;
            }
        }

// Выравнивание текста (числовой enum)
        enum TextAlign: int
        {
            case Left = 0;
            case Center = 1;
            case Right = 2;
        }

// Стиль текста
        class TextStyle extends GsComponent
        {
            public string $Color;
            public int $FontSize = 13;
            public TextAlign $TextAlign = TextAlign::Left;

            public function __construct(?int $size = null, ?TextAlign $align = null) {
                $this->type = 'text_style';

                if ($size !== null) $this->FontSize = $size;
                if ($align !== null) $this->TextAlign = $align;
            }
        }

// Элемент списка (ListTile)
        class ListTile extends TextLabel
        {
            public ?string $IconLeftUrl = null;
            public ?string $IconRightUrl = null;

            public function __construct() {
                $this->type = 'text_line';
            }
        }

// Интерфейс для Drag&Drop (документация)
        trait IGsDragContainer
        {
            public bool $DragSupport=false;
            public bool $DropSupport=false;
            public string|null $Command = null;
        }


// Ячейка контейнера (CellContainer)
        class CellContainer extends GsComponent
        {
            use \BotSdk\IBacgroundContainer;
            use \BotSdk\IGsDragContainer;

            public bool $DragSupport=false;
            public bool $DropSupport=false;
            public ?string $LabelLeft = null;
            public ?string $IconLeft = null;
            public bool $BgPreserveAspect = false;
            public ?string $LabelRight = null;
            public ?string $IconRight = null;
            public int $BarIndex = 3;
            public string $BgUrl;
            public string $BgColor;
            public ?string $ImageUrl = null;
            public bool $IsSelectable = false;
            public bool $IsSelect = false;
            public ?string $Label = null;

            public function __construct() {
                $this->type = 'cell';
            }
        }

// Сетка (GridContainer)
        class GridContainer extends GsContainer
        {
            public int $SizeX = 64;
            public int $SizeY = 64;
            public int $SpacingX = 4;
            public int $SpacingY = 4;
            public int $RowCountFixed = 0;

            public function __construct() {
                $this->type = 'grid_container';
            }
        }

// Горизонтальный контейнер (RowContainer)
        class RowContainer extends GsContainer
        {
            public int $Size = 120;
            public TextAlign $Align = TextAlign::Left;
            public int $Spacing = 12;

            public function __construct() {
                $this->type = 'row';
            }
        }

// Вертикальный контейнер (ColumnContainer)
        class ColumnContainer extends GsContainer
        {
            public int $Size = 120;
            public TextAlign $Align = TextAlign::Left;
            public int $Spacing = 12;

            public function __construct() {
                $this->type = 'column';
            }
        }

// Текстовая метка (TextLabel)
        class TextLabel extends TextStyle
        {
            public ?string $Text = null;

            public function __construct(?string $text = null, ?int $size = null, ?TextAlign $align = null) {
                $this->type = 'text';
                $this->Text = $text;
                $this->TextAlign = $align ?? TextAlign::Left;

                if ($size !== null) {
                    $this->FontSize = $size;
                }
            }
        }

// Статистическая строка (StatLineGSC)
        class StatLineGSC extends GsComponent
        {
            public ?string $IconPrefixUrl = null;
            public ?string $Text = null;
            public ?string $Postfix = null;
            public ?string $Description = null;
            public int $Value = 0;
            public int $Max = 100;

            public function __construct() {
                $this->type = 'stat';
            }
        }

// Изображение (ImageRect)
        class ImageRect extends GsComponent
        {
            use \BotSdk\IBacgroundContainer;

            public string $BgUrl;
            public string $BgColor;
            public bool $BgPreserveAspect =false;

            public function __construct() {
                $this->type = 'img';
            }
        }

// Кнопка (ButtonInline)
        class ButtonInline extends GsComponent
        {
            use \BotSdk\IBacgroundContainer;

            public string $BgUrl;
            public string $BgColor;
            public bool $BgPreserveAspect = false;
            public int $Padding = 8;
            public bool $IsTransaprent = false;
            public ?string $Text = null;
            public ?TextStyle $TextStyle = null;
            public ?string $IconLeftUrl = null;
            public ?string $IconRightUrl = null;
            public ?string $AlertMessage = null;

            public function __construct(
                ?string    $t = null,
                ?string    $command = null,
                ?string    $iconLeftUrl = null,
                ?string    $iconRightUrl = null,
                ?bool      $IsTransaprent = false,
                ?int       $Padding = 8,
                ?TextStyle $style = null
            ) {
                $this->type = 'button';
                if ($t !== null) {
                    $this->Text = $t;
                    $this->Command = $command ?? $t;
                    $this->IsTransaprent = $IsTransaprent;
                    $this->Padding = $Padding;
                    $this->IconLeftUrl = $iconLeftUrl;
                    $this->IconRightUrl = $iconRightUrl;
                    $this->TextStyle = $style;
                }
            }
        }

// Слой для ImageLayerinContainer (новый класс)
        enum LayerAnimation: int
        {
            case none = 0;
            case bounce = 1;
            case air = 2;
        }

        class Layer
        {
            use \BotSdk\IBacgroundContainer;

            public string $BgUrl;
            public string $BgColor;
            public bool $BgPreserveAspect =false;
            public LayerAnimation $Animation = LayerAnimation::none;

            public function __construct(?string $url = null) {
                if ($url !== null) {
                    $this->BgUrl = $url;
                }
            }
        }

// Контейнер с наслоением изображений (новый класс)
        class ImageLayerinContainer extends GsComponent
        {
            /** @var Layer[] */
            public array $Layers = [];
            public bool $IsCentredMode = false;
            public bool $IsFill = false;
            public bool $IsFlip = false;

            public function __construct() {
                $this->type = 'layering';
            }


    }
