<?php

    namespace States;

    use BotSdk\BaseState;
    use BotSdk\ButtonInline;
    use BotSdk\ScreenState;
    use BotSdk\TextAlign;
    use BotSdk\TextLabel;
    use BotSdk\TextStyle;

    class StartState extends BaseState
    {
        public function Command(): ScreenState {
            $screen = new ScreenState();

            if($this->service==null){
                die("no ser");
            }

            if ($this->service->ReadData()->Command == "start") return $this->MoveToState(StartState::class);
            if ($this->service->ReadData()->Command == "inv") return $this->MoveToState(InvState::class);
            if ($this->service->ReadData()->Command == "home") return $this->MoveToState(HomeState::class);
            if ($this->service->ReadData()->Command == "design") return $this->MoveToState(DesignState::class);

            $screen->BackgroundImage = Src("back.png");


            $screen->Add( new TextLabel("\n\nGoblins & Bomjes", size: 50, align: TextAlign::Center));
            $screen->Add( new TextLabel("\n CHARACTER III", size: 32, align: TextAlign::Center));

            $screen->Add( new TextLabel("\n\n x", size: 50, align: TextAlign::Center));

            $screen->Buttons[] = new ButtonInline("Press to start...", "inv",  style: new TextStyle(40, TextAlign::Center), IsTransaprent: true);
            $screen->Buttons[] = new ButtonInline("Restart",  style: new TextStyle(40, TextAlign::Center), IsTransaprent: true);
            $screen->Buttons[] = new ButtonInline("design",  style: new TextStyle(40, TextAlign::Center), IsTransaprent: true);

            return $screen;
        }
    }

    class InvState extends BaseState
    {
        public function Command(): ScreenState {
            $screen = new ScreenState();

            if ($this->service->ReadData()->Command == "start") return $this->MoveToState(StartState::class);
            if ($this->service->ReadData()->Command == "inv") return $this->MoveToState(InvState::class);
            if ($this->service->ReadData()->Command == "home") return $this->MoveToState(HomeState::class);

            $screen->Add( new TextLabel("This InvState", size: 20, align: TextAlign::Center));

            $screen->Container->Items[] = new ButtonInline("start");
            $screen->Container->Items[] = new ButtonInline("inv");
            $screen->Container->Items[] = new ButtonInline("home");

            return $screen;
        }
    }

    class HomeState extends BaseState
    {
        public function Command(): ScreenState {
            $screen = new ScreenState();

            if ($this->service->ReadData()->Command == "start") return $this->MoveToState(StartState::class);
            if ($this->service->ReadData()->Command == "inv") return $this->MoveToState(InvState::class);
            if ($this->service->ReadData()->Command == "home") return $this->MoveToState(HomeState::class);

            $screen->Container->Items[] = new TextLabel("This HomeState");
            $screen->Container->Items[] = new ButtonInline("start");
            $screen->Container->Items[] = new ButtonInline("inv");
            $screen->Container->Items[] = new ButtonInline("home");

            return $screen;
        }
    }
