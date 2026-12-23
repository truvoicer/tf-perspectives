// packages/truvoicer/tf-perspectives/resources/js/pages/perspective-categories/show.tsx
import { PerspectiveCategoriesShow as CategoriesShowComponent } from '@truvoicer/tf-perspectives-ui';
import { CategoryShowProps } from '@truvoicer/tf-perspectives-ui/pages';

export default function CategoryShow({ category, perspectives }: CategoryShowProps) {

    return (
       <CategoriesShowComponent
           category={category}
           perspectives={perspectives}
       />
    );
}
