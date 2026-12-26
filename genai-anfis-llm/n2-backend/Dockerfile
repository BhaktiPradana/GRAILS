FROM mintplexlabs/anythingllm:render

USER root

RUN mkdir -p /data/storage

RUN ln -s /data/storage /storage

RUN chown -R anythingllm /data/storage

USER anythingllm

ENV STORAGE_DIR="/data/storage"

ENV SERVER_PORT=7860

ENTRYPOINT ["/bin/bash", "/usr/local/bin/render-entrypoint.sh"]
