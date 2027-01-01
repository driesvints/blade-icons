<?php

declare(strict_types=1);

namespace BladeUI\Icons\Components;

use BladeUI\Icons\Svg as SvgIcon;
use Closure;
use Illuminate\View\Component;

final class Svg extends Component
{
    public function render(): Closure
    {
        return fn (array $data): string => $this->makeSvg($data)->toHtml();
    }

    public function resolveView(): Closure
    {
        return fn (array $data): SvgIcon => $this->makeSvg($data);
    }

    private function makeSvg(array $data): SvgIcon
    {
        $attributes = $data['attributes']->getIterator()->getArrayCopy();

        $class = $attributes['class'] ?? '';

        unset($attributes['class']);

        return svg($this->componentName, $class, $attributes);
    }
}
