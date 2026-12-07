// packages/truvoicer/tf-perspectives/resources/js/pages/categories/index.tsx
import { Link, router, usePage } from '@inertiajs/react';
import { Row, Col, Card } from 'react-bootstrap';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faLayerGroup } from '@fortawesome/free-solid-svg-icons';
import {
    Layout,
    BreadcrumbsBlock,
} from '@truvoicer/tf-perspectives';
import { categoryIcon } from '@truvoicer/tf-perspectives/lib';
import type { Category } from '@truvoicer/tf-perspectives/types';
import { route } from 'ziggy-js';
import { useEffect } from 'react';

interface CategoriesIndexProps {
    categories: Category[];
}

export default function CategoriesIndex() {

    const { categories } = usePage().props as unknown as { categories: Category[] };
    useEffect(() => {
        router.reload({ only: ['categories'], preserveScroll: true, preserveState: true });
    }, []);
    return (
        <Layout>
            <div className="tf-panel">

<BreadcrumbsBlock items={[{ label: 'Categories' }]} />
                <h1 className="tf-page-title">
                    <FontAwesomeIcon icon={faLayerGroup} className="me-2" />
                    Categories
                </h1>
                <p className="text-muted mb-4">
                    Every perspective lives somewhere. Choose a lens.
                </p>

                <Row className="g-3">
                    {Array.isArray(categories) && categories.map((c) => (
                        <Col key={c.id} md={6} lg={4}>
                            <Link
                                href={route('perspectives.categories.show', { slug: c.slug })}
                                className="tf-cat-card"
                                style={{ ['--cat' as any]: c.color }}
                            >
                                <div className="tf-cat-card-icon">
                                    <FontAwesomeIcon icon={categoryIcon(c.icon)} />
                                </div>
                                <div className="tf-cat-card-body">
                                    <h3>{c.name}</h3>
                                    {c.description && <p>{c.description}</p>}
                                    <small>
                                        {c.perspectives_count ?? 0} perspective
                                        {(c.perspectives_count ?? 0) === 1 ? '' : 's'}
                                    </small>
                                </div>
                            </Link>
                        </Col>
                    ))}
                </Row>
            </div>
        </Layout>
    );
}
