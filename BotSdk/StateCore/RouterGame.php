<?php

    namespace BotSdk\StateCore;

    use BotSdk\BaseState;
    use SdkGService;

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
