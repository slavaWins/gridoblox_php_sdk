<?php

    namespace BotSdk;

    use SdkGService;

    interface IBaseState
    {
        public function Command(): ScreenState;
    }

    class BaseState implements IBaseState
    {
        public SdkGService $service;

        public function __construct(SdkGService $_service) {
            $this->service = $_service;
        }


        public function MoveToState(string $classType): ScreenState {

            $this->service->ReadData()->Command = "";
            /*
            if (get_called_class() == $classType) {
                $screen = new ScreenState();
                $screen->Container->Items[] = new TextLabel("Попытка перехода на тот же стейт. Ошибка рекусрии");
                return $screen;
            }
            */
            //Создаем новый стейт по названию класса
            $state = new $classType($this->service);

            //Сейвим в плеер дату что мы теперь в этом стейте
            //Убераем название папки и всякое лишнее, +на линухе слеши в другую сторону
            $classType = str_replace("\\", "/", $classType);
            $classType = basename( $classType);
            $this->service->CustomState = $classType;

            return $state->Command();
        }

        public function Command(): ScreenState {

            $request = $this->service->ReadData();

            if ($request->Command == "GoTo") {

                $this->MoveToState(BaseState::class);
            }

            $screen = new ScreenState();
            $screen->Container = new GsContainer();
            $screen->Container->Items = [];

            $label = new TextLabel();
            $label->Text = "\n\n x\n";
            $label->FontSize = 66;
            $label->TextAlign = TextAlign::Center;
            $screen->Container->Items[] = $label;

            $label = new TextLabel();
            $label->Text = "Base State";
            $label->FontSize = 46;
            $label->TextAlign = TextAlign::Center;
            $screen->Container->Items[] = $label;


            return $screen;

        }

    }

    class  RouterGame
    {
        function getStatesByParent(string $parentClass): array {
            $states = [];
            foreach (get_declared_classes() as $class) {
                if (is_subclass_of($class, $parentClass)) {
                    $states[] = $class;
                }
            }

            return $states;
        }

        public function RouteState(string $name, string $defState, SdkGService $service): BaseState {
            $nameClass = $this->GetStateByName($name, $defState);
//print_r($nameClass);
            $state = new $nameClass($service);

            return $state;
        }

        public function GetStateByName(string $name, string $defState): ?string {

            $name = str_replace("\\", "/", $name);

            $states = $this->getStatesByParent(BaseState::class);

            foreach ($states as $stateOrig) {

                $state = str_replace("\\", "/", $stateOrig);
                $state = basename($state);

                if ($state == basename($name)) {
                    return $stateOrig;
                }
            }

            return $defState;
        }

    }
