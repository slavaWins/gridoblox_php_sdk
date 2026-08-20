<?php

    namespace BotSdk;


    class GsComponent
    {
        public string $type;
    }

    class GsContainer
    {
        public array $Items = [];
    }

    class HeaderStat
    {
        public string $Label;
        public string $IconUrl;
        public int $Value;
    }

    class ScreenState
    {
        public ?string $Title = null;
        public ?string $BackgroundImage = null;
        public array $Buttons = [];
        public array $HeaderStats = [];
        public ?GsContainer $Container = null;

        public function __construct() {
            $this->Container = new GsContainer();
            $this->Container->Items = [];
        }

        public function Add(GsComponent $component): void {
            $this->Container->Items[] = $component;
        }
    }

    enum TextAlign: int
    {
        case Left = 0;
        case Center = 1;
        case Right = 2;
    }

    class TextStyle extends GsComponent
    {
        public string $Color;
        public int $FontSize = 13;
        public TextAlign $TextAlign = TextAlign::Left;

        public function __construct(?int $size = null, ?TextAlign $align = null) {
            $this->type = 'text_style';

            if ($size !== null)  $this->FontSize = $size;
            if ($align !== null)  $this->TextAlign = $align;

        }
    }

    class ListTile extends TextLabel
    {
        public ?string $IconLeftUrl = null;
        public ?string $IconRightUrl = null;

        public function __construct() {
            $this->type = 'text_line';
        }
    }

    class CellContainer extends GsComponent
    {
        public bool $IsSelectable = false;
        public bool $IsSelect = false;
        public ?ButtonInline $BottomTextLine = null;
        public ?string $Label = null;
        public ?string $Command = null;
        public ?string $ImageUrl = null;

        public function __construct() {
            $this->type = 'cell';
        }
    }

    class GridContainer extends TextLabel
    {
        public int $Size = 120;
        public array $Cells = [];

        public function __construct() {
            $this->type = 'grid_container';
        }
    }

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

    class ImageRect extends GsComponent
    {
        public string $Url;

        public function __construct() {
            $this->type = 'img';
        }
    }

    class ButtonInline extends GsComponent
    {
        public ?string $Color = null;
        public int $Padding = 8;
        public bool $IsTransaprent = false;
        public ?string $Command = null;
        public ?string $Text = null;
        public ?TextStyle $TextStyle = null;
        public ?string $IconLeftUrl = null;
        public ?string $IconRightUrl = null;
        public ?string $AlertMessage = null;

        public function __construct(string $t = null, ?string $command = null, ?string $iconLeftUrl = null, ?string $iconRightUrl = null
            , ?bool $IsTransaprent = false
            , ?int $Padding = 8
            , ?TextStyle $style = null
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


    class PlayCommandRequest
    {
        public int $PlaceId;
        public string $Command;
    }

    class PlayerDataModel // implements IBaseModel (если нужен интерфейс)
    {
        public int $Id;
        public int $PlayerId;
        public int $PlaceId;
        public string $CustomState;
        public string $CustomData;
        public ?\DateTime $CreatedAt = null;
        public ?\DateTime $UpdatedAt = null;
    }

    class CommandServerRequest
    {
        public int $PlaceId;
        public string $Command;
        public int $PlayerId;
        public string $PlayerName;
        public string $Token;
        public PlayerDataModel|array $PlayerData;
    }

    class RemoteServerResponse
    {
        public ScreenState $Screen;
        public string $CustomState;
        public string $CustomData;
    }
