FROM gomicro/goose

ADD /goose/entrypoint.sh /entrypoint.sh
ADD /goose/migrations /migrations/

RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
