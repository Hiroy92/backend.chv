import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { useState } from '@wordpress/element';
import { Button } from '@wordpress/components';

import RudoModal from './components/RudoModal';
import './style.scss';

const BLOCK_NAME = 'rudo/video-block';

registerBlockType(BLOCK_NAME, {
    title: __('Rudo Video', 'rudo-vod-adm'),
    description: __('Inserta un video desde tu plataforma Rudo.', 'rudo-vod-adm'),
    category: 'embed',
    icon: 'video-alt3',
    keywords: [__('rudo'), __('video'), __('vod')],

    attributes: {
        videoId: {
            type: 'string',
            default: ''
        },
        videoTitle: {
            type: 'string',
            default: ''
        },
        embed: {
            type: 'string',
            default: ''
        },
        width: {
            type: 'string',
            default: '100%'
        },
        height: {
            type: 'string',
            default: '400'
        }
    },

    edit: ({ attributes, setAttributes }) => {
        const blockProps = useBlockProps();
        const [isModalOpen, setModalOpen] = useState(false);
        const { videoId, videoTitle, embed } = attributes;

        const handleVideoSelect = (video) => {
            setAttributes({
                videoId: video.key,
                videoTitle: video.title,
                embed: video.embed,
                width: video.width || '100%',
                height: video.height || '400'
            });
            setModalOpen(false);
        };

        const handleRemoveVideo = () => {
            setAttributes({
                videoId: '',
                videoTitle: '',
                embed: '',
                width: '100%',
                height: '400'
            });
        };

        return (
            <div {...blockProps}>
                <div className="rudo-video-block-editor">
                    {!videoId ? (
                        <div className="rudo-video-placeholder">
                            <div className="rudo-video-placeholder-content">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 5v14l11-7z" fill="currentColor" />
                                </svg>
                                <h3>{__('Rudo Video', 'rudo-vod-adm')}</h3>
                                <p>{__('Selecciona un video de tu plataforma Rudo', 'rudo-vod-adm')}</p>
                                <Button
                                    isPrimary
                                    onClick={() => setModalOpen(true)}
                                >
                                    {__('Seleccionar Video', 'rudo-vod-adm')}
                                </Button>
                            </div>
                        </div>
                    ) : (
                        <div className="rudo-video-selected">
                            <div className="rudo-video-preview">
                                <div
                                    className="rudo-video-embed"
                                    dangerouslySetInnerHTML={{ __html: embed }}
                                />
                            </div>
                            <div className="rudo-video-info">
                                <h4>{videoTitle || __('Video de Rudo', 'rudo-vod-adm')}</h4>
                                <p><strong>ID:</strong> {videoId}</p>
                                <div className="rudo-video-actions">
                                    <Button
                                        isSecondary
                                        onClick={() => setModalOpen(true)}
                                    >
                                        {__('Cambiar Video', 'rudo-vod-adm')}
                                    </Button>
                                    <Button
                                        isDestructive
                                        onClick={handleRemoveVideo}
                                    >
                                        {__('Remover', 'rudo-vod-adm')}
                                    </Button>
                                </div>
                            </div>
                        </div>
                    )}

                    {isModalOpen && (
                        <RudoModal
                            onClose={() => setModalOpen(false)}
                            onSelectVideo={handleVideoSelect}
                        />
                    )}
                </div>
            </div>
        );
    },

    save: ({ attributes }) => {
        const { embed } = attributes;

        if (!embed) {
            return null;
        }

        return (
            <div className="rudo-video-block">
                <div dangerouslySetInnerHTML={{ __html: embed }} />
            </div>
        );
    },
});