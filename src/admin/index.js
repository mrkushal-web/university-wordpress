import { useState } from '@wordpress/element';
import { useSelect, useDispatch } from '@wordpress/data';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

import './style.scss';

/*--------- Program Details Start ---------*/

function ProgramDetails() {

    const { postType, meta } = useSelect((select) => ({
        postType: select('core/editor').getCurrentPostType(),
        meta: select('core/editor').getEditedPostAttribute('meta') || {},
    }), []);

    const { editPost } = useDispatch('core/editor');

    const [collapsed, setCollapsed] = useState({});

    if (postType !== 'program') {
        return null;
    }

    const sections = meta.content_sections || [];

    const updateMeta = (key, value) => {
        editPost({
            meta: {
                ...meta,
                [key]: value,
            },
        });
    };

    const addSection = () => {
        updateMeta('content_sections', [
            ...sections,
            {
                title: '',
                description: '',
                image: 0,
            },
        ]);
    };

    const updateSection = (index, key, value) => {

        const updated = sections.map((section, i) =>
            i === index
                ? { ...section, [key]: value }
                : section
        );

        updateMeta('content_sections', updated);

    };

    const removeSection = (index) => {

        updateMeta(
            'content_sections',
            sections.filter((section, i) => i !== index)
        );

        setCollapsed({});

    };

    const moveSection = (index, direction) => {

        const target = index + direction;

        if (target < 0 || target >= sections.length) {
            return;
        }

        const updated = [...sections];

        [updated[index], updated[target]] =
            [updated[target], updated[index]];

        updateMeta('content_sections', updated);

        setCollapsed({});

    };

    const toggleSection = (index) => {

        setCollapsed((previous) => ({
            ...previous,
            [index]: !previous[index],
        }));

    };

    return (

        <PluginDocumentSettingPanel
            name="university-program-details"
            title="Program Details"
            className="university-program-panel"
        >

            <div className="program_fields">

                <div className="program_field">

                    <label htmlFor="program-academic-year">
                        Academic Year
                    </label>

                    <input
                        id="program-academic-year"
                        type="text"
                        placeholder="2026-27"
                        value={meta.academic_year || ''}
                        onChange={(e) =>
                            updateMeta('academic_year', e.target.value)
                        }
                    />

                </div>

                <div className="program_field">

                    <label htmlFor="program-duration">
                        Duration
                    </label>

                    <input
                        id="program-duration"
                        type="text"
                        placeholder="3 Years"
                        value={meta.duration || ''}
                        onChange={(e) =>
                            updateMeta('duration', e.target.value)
                        }
                    />

                </div>

                <h3>Content Sections</h3>

                {sections.length === 0 && (
                    <p className="empty_sections">
                        No content sections added yet.
                    </p>
                )}

                {sections.map((section, index) => (

                    <div className="program_section" key={index}>

                        <div className="section_header">

                            <strong>
                                {section.title || `Section ${index + 1}`}
                            </strong>

                            <div className="section_actions">

                                <button
                                    type="button"
                                    aria-label="Move section up"
                                    disabled={index === 0}
                                    onClick={() => moveSection(index, -1)}
                                >
                                    ↑
                                </button>

                                <button
                                    type="button"
                                    aria-label="Move section down"
                                    disabled={index === sections.length - 1}
                                    onClick={() => moveSection(index, 1)}
                                >
                                    ↓
                                </button>

                                <button
                                    type="button"
                                    aria-expanded={!collapsed[index]}
                                    onClick={() => toggleSection(index)}
                                >
                                    {collapsed[index] ? 'Expand' : 'Collapse'}
                                </button>

                                <button
                                    type="button"
                                    className="remove_section"
                                    onClick={() => removeSection(index)}
                                >
                                    Remove
                                </button>

                            </div>

                        </div>

                        {!collapsed[index] && (

                            <div className="section_body">

                                <div className="program_field">

                                    <label htmlFor={`section-title-${index}`}>
                                        Title
                                    </label>

                                    <input
                                        id={`section-title-${index}`}
                                        type="text"
                                        value={section.title || ''}
                                        onChange={(e) =>
                                            updateSection(index, 'title', e.target.value)
                                        }
                                    />

                                </div>

                                <div className="program_field">

                                    <label htmlFor={`section-description-${index}`}>
                                        Description
                                    </label>

                                    <textarea
                                        id={`section-description-${index}`}
                                        rows="5"
                                        value={section.description || ''}
                                        onChange={(e) =>
                                            updateSection(index, 'description', e.target.value)
                                        }
                                    />

                                </div>

                                <div className="program_field">

                                    <span className="field_label">
                                        Image (Optional)
                                    </span>

                                    <MediaUploadCheck>

                                        <MediaUpload
                                            allowedTypes={['image']}
                                            value={section.image || 0}
                                            onSelect={(media) =>
                                                updateSection(index, 'image', media.id)
                                            }
                                            render={({ open }) => (

                                                <button
                                                    type="button"
                                                    className="media_button"
                                                    onClick={open}
                                                >
                                                    {section.image
                                                        ? 'Change Image'
                                                        : 'Select Image'}
                                                </button>

                                            )}
                                        />

                                    </MediaUploadCheck>

                                    {!!section.image && (

                                        <div className="selected_image">

                                            <span>
                                                Image ID: {section.image}
                                            </span>

                                            <button
                                                type="button"
                                                className="remove_section"
                                                onClick={() =>
                                                    updateSection(index, 'image', 0)
                                                }
                                            >
                                                Remove Image
                                            </button>

                                        </div>

                                    )}

                                </div>

                            </div>

                        )}

                    </div>

                ))}

                <button
                    type="button"
                    className="add_section"
                    onClick={addSection}
                >
                    + Add Section
                </button>

            </div>

        </PluginDocumentSettingPanel>

    );

}

registerPlugin('university-program-details', {
    render: ProgramDetails,
});

/*--------- Program Details End ---------*/