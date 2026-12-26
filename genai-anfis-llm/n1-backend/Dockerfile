FROM ollama/ollama:latest

ENV OLLAMA_HOST=0.0.0.0:11434

EXPOSE 11434

RUN useradd -m user && chown -R user:user /home/user

USER user

ENTRYPOINT ["/bin/ollama"]

CMD ["serve"]
